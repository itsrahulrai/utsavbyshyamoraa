<?php

namespace App\Services;

use App\Events\OrderPlaced;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class PaymentService
{
    private Api $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(
            config('services.razorpay.key_id'),
            config('services.razorpay.key_secret')
        );
    }

    /** All payment problems go to storage/logs/payments-YYYY-MM-DD.log */
    private function log(string $level, string $message, array $context = []): void
    {
        try {
            Log::channel('payments')->{$level}($message, $context);
        } catch (\Throwable $e) {
            // logging must never break checkout
        }
    }

    public function createRazorpayOrder(Order $order): array
    {
        try {
            $rpOrder = $this->razorpay->order->create([
                'amount'   => (int) round($order->total * 100), // paise (round, not floor)
                'currency' => 'INR',
                'receipt'  => $order->order_number,
            ]);
        } catch (\Throwable $e) {
            $this->log('error', 'Razorpay order create FAILED', [
                'order_id'     => $order->id,
                'order_number' => $order->order_number,
                'amount'       => $order->total,
                'exception'    => get_class($e),
                'message'      => $e->getMessage(),
            ]);
            throw $e;
        }

        // one Payment row per order (retry re-uses it with the new razorpay_order_id)
        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'user_id'            => $order->user_id,
                'razorpay_order_id'  => $rpOrder->id,
                'method'             => 'razorpay',
                'status'             => 'pending',
                'amount'             => $order->total,
            ]
        );

        $this->log('info', 'Razorpay order created', [
            'order_number'      => $order->order_number,
            'razorpay_order_id' => $rpOrder->id,
            'amount'            => $order->total,
        ]);

        return [
            'razorpay_order_id' => $rpOrder->id,
            'amount'            => $rpOrder->amount,
            'currency'          => $rpOrder->currency,
            'key_id'            => config('services.razorpay.key_id'),
        ];
    }

    /**
     * Browser callback after successful payment.
     * Returns TRUE when the payment is (now or already) marked paid.
     */
    public function verifyAndCapture(array $data): bool
    {
        $rpOrderId   = $data['razorpay_order_id']   ?? null;
        $rpPaymentId = $data['razorpay_payment_id'] ?? null;
        $rpSignature = $data['razorpay_signature']  ?? null;

        if (!$rpOrderId || !$rpPaymentId || !$rpSignature) {
            $this->log('warning', 'Callback with missing razorpay fields', ['razorpay_order_id' => $rpOrderId]);
            return false;
        }

        try {
            $this->razorpay->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $rpOrderId,
                'razorpay_payment_id' => $rpPaymentId,
                'razorpay_signature'  => $rpSignature,
            ]);
        } catch (\Throwable $e) {
            $this->log('error', 'Razorpay signature verification FAILED', [
                'razorpay_order_id'   => $rpOrderId,
                'razorpay_payment_id' => $rpPaymentId,
                'exception'           => get_class($e),
                'message'             => $e->getMessage(),
            ]);
            return false;
        }

        try {
            $payment = Payment::where('razorpay_order_id', $rpOrderId)->first();
            if (!$payment) {
                $this->log('error', 'Signature OK but Payment row not found', ['razorpay_order_id' => $rpOrderId]);
                return false;
            }

            $this->markPaid($payment, $rpPaymentId, $rpSignature, 'callback');
            return true;
        } catch (\Throwable $e) {
            $this->log('critical', 'Payment verified but DB update FAILED (customer may have paid!)', [
                'razorpay_order_id'   => $rpOrderId,
                'razorpay_payment_id' => $rpPaymentId,
                'exception'           => get_class($e),
                'message'             => $e->getMessage(),
                'trace'               => substr($e->getTraceAsString(), 0, 1500),
            ]);
            return false;
        }
    }

    /**
     * Idempotent: callback AND webhook can both call this, only the first one changes data.
     */
    public function markPaid(Payment $payment, ?string $rpPaymentId, ?string $signature, string $source): bool
    {
        $newlyPaid = false;
        $order     = null;

        DB::transaction(function () use ($payment, $rpPaymentId, $signature, $source, &$newlyPaid, &$order) {
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if ($locked->status === 'paid') {
                return; // already processed (callback + webhook race / refresh)
            }

            $locked->update([
                'payment_id'         => $rpPaymentId ?: $locked->payment_id,
                'razorpay_signature' => $signature   ?: $locked->razorpay_signature,
                'status'             => 'paid',
                'paid_at'            => now(),
            ]);

            $order = $locked->order;
            $wasReleased = $order->status === 'cancelled';

            $order->update([
                'payment_status' => 'paid',
                'status'         => in_array($order->status, ['pending', 'cancelled'], true) ? 'confirmed' : $order->status,
            ]);

            if ($wasReleased) {
                $this->log('critical', 'Payment arrived for an order that was already released - CHECK STOCK MANUALLY', [
                    'order_number' => $order->order_number,
                    'payment_id'   => $rpPaymentId,
                ]);
            }

            $newlyPaid = true;
        });

        if ($newlyPaid && $order) {
            $this->log('info', "Payment marked PAID via {$source}", [
                'order_number' => $order->order_number,
                'payment_id'   => $rpPaymentId,
            ]);

            // E-mail problems (SMTP down etc.) must NEVER turn a paid order into a "failed" one
            try {
                event(new OrderPlaced($order));
            } catch (\Throwable $e) {
                $this->log('error', 'Order confirmation e-mail FAILED (payment is fine)', [
                    'order_number' => $order->order_number,
                    'exception'    => get_class($e),
                    'message'      => $e->getMessage(),
                ]);
            }
        }

        return $newlyPaid;
    }

    /**
     * Razorpay webhook - safety net when customer closes browser / loses session after paying.
     * Returns HTTP status code.
     */
    public function handleWebhook(string $payload, ?string $signature): int
    {
        $secret = config('services.razorpay.webhook_secret');

        if (!$secret) {
            $this->log('error', 'Webhook received but RAZORPAY_WEBHOOK_SECRET is not set in .env');
            return 500;
        }

        try {
            $this->razorpay->utility->verifyWebhookSignature($payload, (string) $signature, $secret);
        } catch (\Throwable $e) {
            $this->log('warning', 'Webhook signature invalid', ['message' => $e->getMessage()]);
            return 400;
        }

        try {
            $body   = json_decode($payload, true) ?: [];
            $event  = $body['event'] ?? '';
            $entity = $body['payload']['payment']['entity'] ?? [];
            $rpOrderId   = $entity['order_id'] ?? ($body['payload']['order']['entity']['id'] ?? null);
            $rpPaymentId = $entity['id'] ?? null;

            $this->log('info', "Webhook: {$event}", ['razorpay_order_id' => $rpOrderId, 'payment_id' => $rpPaymentId]);

            if (!$rpOrderId) {
                return 200;
            }

            $payment = Payment::where('razorpay_order_id', $rpOrderId)->first();

            // Customer opened an older Razorpay order (retry in another tab) -> find by receipt
            if (!$payment) {
                $receipt = $this->razorpay->order->fetch($rpOrderId)->receipt ?? null;
                $order   = $receipt ? Order::where('order_number', $receipt)->first() : null;
                $payment = $order ? Payment::where('order_id', $order->id)->first() : null;
            }

            if (!$payment) {
                $this->log('error', 'Webhook: no matching Payment/Order', ['razorpay_order_id' => $rpOrderId]);
                return 200; // do not make Razorpay retry forever
            }

            if (in_array($event, ['payment.captured', 'order.paid'], true)) {
                $this->markPaid($payment, $rpPaymentId, null, 'webhook');
            } elseif ($event === 'payment.failed' && $payment->status !== 'paid') {
                // NOT cancelling: customer can still retry inside the same Razorpay popup.
                $payment->update(['gateway_response' => [
                    'last_failure' => [
                        'code'        => $entity['error_code']        ?? null,
                        'description' => $entity['error_description'] ?? null,
                        'reason'      => $entity['error_reason']      ?? null,
                        'step'        => $entity['error_step']        ?? null,
                        'at'          => now()->toDateTimeString(),
                    ],
                ]]);
                $this->log('warning', 'Webhook: payment attempt failed', [
                    'order_id'    => $payment->order_id,
                    'code'        => $entity['error_code']        ?? null,
                    'description' => $entity['error_description'] ?? null,
                    'reason'      => $entity['error_reason']      ?? null,
                ]);
            }

            return 200;
        } catch (\Throwable $e) {
            $this->log('critical', 'Webhook processing FAILED', [
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
                'trace'     => substr($e->getTraceAsString(), 0, 1500),
            ]);
            return 500; // Razorpay will retry later
        }
    }

    public function initiateRefund(Order $order): void
    {
        $payment = $order->payment;
        if (!$payment || $payment->status !== 'paid') return;

        $refund = $this->razorpay->payment->fetch($payment->payment_id)->refund([
            'amount' => (int) round($order->total * 100),
        ]);

        $payment->update([
            'refund_id'     => $refund->id,
            'refund_amount' => $order->total,
            'status'        => 'refunded',
        ]);

        $order->update(['payment_status' => 'refunded']);
    }
}
