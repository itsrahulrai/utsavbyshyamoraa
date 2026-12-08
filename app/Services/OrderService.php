<?php

namespace App\Services;

use App\Exceptions\CheckoutException;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public function __construct(private CartService $cartService) {}

    /**
     * @param bool $clearCart  COD  => true  (order is final, clear cart now)
     *                         Razorpay => false (clear cart ONLY after payment success,
     *                         so if payment fails the customer still has the cart)
     */
    public function createFromCart(array $checkoutData, bool $clearCart = true): Order
    {
        return DB::transaction(function () use ($checkoutData, $clearCart) {
            $userId      = $checkoutData['user_id'];
            $cartItems   = $this->cartService->getItems();
            $couponCode  = $checkoutData['coupon_code'] ?? null;
            $totals      = $this->cartService->totals($couponCode);

            if ($cartItems->isEmpty()) {
                throw new CheckoutException('Your cart is empty.');
            }

            // ---- Validate every cart line BEFORE creating anything -------------
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;

                if (!$product) {
                    throw new CheckoutException('An item in your cart is no longer available. Please review your cart.');
                }

                if ($cartItem->product_variant_id) {
                    $variant = ProductVariant::whereKey($cartItem->product_variant_id)->lockForUpdate()->first();
                    if (!$variant) {
                        throw new CheckoutException('"' . $product->name . '" variant is no longer available. Please review your cart.');
                    }
                    if ($variant->stock !== null && $variant->stock < $cartItem->quantity) {
                        throw new CheckoutException('Sorry, only ' . max(0, (int) $variant->stock) . ' left of "' . $product->name . '". Please update your cart.');
                    }
                } elseif ($product->manage_stock) {
                    $fresh = Product::whereKey($product->id)->lockForUpdate()->first();
                    if (!$fresh || $fresh->stock < $cartItem->quantity) {
                        throw new CheckoutException('Sorry, "' . $product->name . '" is out of stock or has limited quantity. Please update your cart.');
                    }
                }
            }

            $coupon = null;
            if ($couponCode) {
                $coupon = Coupon::where('code', strtoupper($couponCode))->first();
            }

            // Create order
            $order = Order::create([
                'order_number'          => Order::generateOrderNumber(),
                'user_id'               => $userId,
                'coupon_id'             => $coupon?->id,
                'shipping_name'         => $checkoutData['shipping_name'],
                'shipping_phone'        => $checkoutData['shipping_phone'],
                'shipping_address_line1'=> $checkoutData['shipping_address_line1'],
                'shipping_address_line2'=> $checkoutData['shipping_address_line2'] ?? null,
                'shipping_city'         => $checkoutData['shipping_city'],
                'shipping_state'        => $checkoutData['shipping_state'],
                'shipping_pincode'      => $checkoutData['shipping_pincode'],
                'shipping_country'      => $checkoutData['shipping_country'] ?? 'India',
                'subtotal'              => $totals['subtotal'],
                'shipping_charge'       => $totals['shippingCharge'],
                'tax_amount'            => $totals['taxAmount'],
                'discount_amount'       => $totals['discount'],
                'total'                 => $totals['total'],
                'coupon_code'           => $couponCode,
                'payment_method'        => $checkoutData['payment_method'],
                'payment_status'        => $checkoutData['payment_method'] === 'cod' ? 'pending' : 'pending',
                'notes'                 => $checkoutData['notes'] ?? null,
            ]);

            // Create order items + deduct stock
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                $variant = $cartItem->productVariant;

                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_id'         => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name'       => $product->name,
                    'product_sku'        => $variant?->sku ?? $product->sku,
                    'variant_label'      => $variant?->label,
                    'product_image'      => $product->thumbnail,
                    'quantity'           => $cartItem->quantity,
                    'price'              => $product->price,
                    'sale_price'         => $product->sale_price,
                    'tax_rate'           => $product->tax_rate,
                    'total'              => $cartItem->line_total,
                ]);

                // Deduct stock
                if ($variant && $variant->stock !== null) {
                    $variant->decrement('stock', $cartItem->quantity);
                } elseif ($product->manage_stock) {
                    $product->decrement('stock', $cartItem->quantity);
                }
            }

            // Increment coupon usage
            if ($coupon) {
                $coupon->increment('used_count');
            }

            // Clear cart (COD only; Razorpay clears after successful payment)
            if ($clearCart) {
                $this->cartService->clear();
            }

            // event(new OrderPlaced($order));
            // Send email only for COD
                // if ($order->payment_method === 'cod') {
                //     event(new OrderPlaced($order));
                // }

            return $order;
        });
    }

    /**
     * Give stock + coupon back for an order that was NEVER paid
     * (gateway down, customer abandoned, stale pending order).
     * Safe to call twice. Never touches a paid order.
     */
    public function releaseUnpaid(Order $order, string $reason): bool
    {
        try {
            return DB::transaction(function () use ($order, $reason) {
                $order = Order::whereKey($order->id)->lockForUpdate()->first();

                if (!$order || $order->payment_status === 'paid' || $order->status === 'cancelled') {
                    return false;
                }

                foreach ($order->items as $item) {
                    if ($item->product_variant_id && $item->productVariant && $item->productVariant->stock !== null) {
                        $item->productVariant->increment('stock', $item->quantity);
                    } elseif ($item->product && $item->product->manage_stock) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }

                if ($order->coupon_id) {
                    Coupon::where('id', $order->coupon_id)->where('used_count', '>', 0)->decrement('used_count');
                }

                $order->update(['status' => 'cancelled', 'payment_status' => 'failed']);

                Payment::where('order_id', $order->id)->where('status', 'pending')->update(['status' => 'failed']);

                Log::channel('payments')->warning('Unpaid order released', [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'reason'       => $reason,
                ]);

                return true;
            });
        } catch (\Throwable $e) {
            Log::channel('payments')->error('releaseUnpaid failed', [
                'order_id'  => $order->id,
                'reason'    => $reason,
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Customer started a NEW checkout: free old unpaid online orders (older than $minutes)
     * so their stock is not stuck forever.
     */
    public function expireStaleUnpaid(int $userId, int $minutes = 30): void
    {
        $stale = Order::where('user_id', $userId)
            ->where('payment_method', 'razorpay')
            ->where('payment_status', 'pending')
            ->where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes($minutes))
            ->get();

        foreach ($stale as $order) {
            $this->releaseUnpaid($order, "Unpaid for more than {$minutes} minutes");
        }
    }

   public function updateStatus(Order $order, string $status, ?string $trackingNumber = null): Order
{
    $previousStatus = $order->status;

    $order->update([
        'status'          => $status,
        'tracking_number' => $trackingNumber ?? $order->tracking_number,
        'delivered_at'    => $status === 'delivered' ? now() : $order->delivered_at,
    ]);

    event(new OrderStatusUpdated($order, $previousStatus));

    return $order->fresh();
}

    public function cancel(Order $order): void
    {
        if (!$order->canBeCancelled()) {
            throw new \Exception('Order cannot be cancelled at this stage.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'cancelled']);

            // Restore stock
            foreach ($order->items as $item) {
                if ($item->productVariant) {
                    $item->productVariant->increment('stock', $item->quantity);
                } else {
                    $item->product?->increment('stock', $item->quantity);
                }
            }

            // Refund if paid via Razorpay
            if ($order->payment_status === 'paid' && $order->payment_method === 'razorpay') {
                app(PaymentService::class)->initiateRefund($order);
            }
        });
    }
}
