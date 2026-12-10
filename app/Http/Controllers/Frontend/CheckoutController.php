<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\CheckoutException;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    private const GENERIC_ERROR = 'Sorry, something went wrong while placing your order. Please try again. If the problem continues, call us and we will help you immediately.';

    public function __construct(
        private CartService $cartService,
        private OrderService $orderService,
        private PaymentService $paymentService,
        private TrackingService $tracking
    ) {}

    /** Technical details -> storage/logs/payments-*.log (customer never sees these) */
    private function logError(string $stage, \Throwable $e, array $extra = []): void
    {
        try {
            Log::channel('payments')->error("Checkout error @ {$stage}", array_merge([
                'user_id'   => Auth::id(),
                'ip'        => request()->ip(),
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
                'file'      => $e->getFile() . ':' . $e->getLine(),
                'trace'     => substr($e->getTraceAsString(), 0, 1500),
            ], $extra));
        } catch (\Throwable $ignore) {
            // never break checkout because of logging
        }
    }

    public function index()
    {
        $items = $this->cartService->getItems();
        if ($items->isEmpty()) return redirect()->route('cart.index')->with('error', 'Your cart is empty.');

        $totals    = $this->cartService->totals(session('coupon_code'));
        $addresses = collect();

        if (Auth::check()) {
            $user         = Auth::user();
            $saved        = $user->addresses()->orderByDesc('is_default')->get();
            $seen         = $saved->map(fn($a) => strtolower(trim((string) $a->address_line1)) . '|' . trim((string) $a->pincode))->all();
            $recentOrders = $user->orders()
                ->whereNotNull('shipping_address_line1')
                ->latest()
                ->take(10)
                ->get();

            $addresses = collect($saved);
            foreach ($recentOrders as $order) {
                $key = strtolower(trim((string) $order->shipping_address_line1)) . '|' . trim((string) $order->shipping_pincode);
                if ($key === '|' || in_array($key, $seen, true)) {
                    continue;
                }
                $seen[] = $key;
                $addresses->push((object) [
                    'id'            => 'order-' . $order->id,
                    'name'          => $order->shipping_name ?: $user->name,
                    'phone'         => $order->shipping_phone ?: $user->phone,
                    'address_line1' => $order->shipping_address_line1,
                    'address_line2' => $order->shipping_address_line2,
                    'city'          => $order->shipping_city,
                    'state'         => $order->shipping_state,
                    'pincode'       => $order->shipping_pincode,
                    'type'          => 'Recent Order',
                    'is_default'    => false,
                    'full_address'  => implode(', ', array_filter([
                        $order->shipping_address_line1,
                        $order->shipping_address_line2,
                        $order->shipping_city,
                        $order->shipping_state,
                        $order->shipping_pincode,
                    ])),
                ]);
            }
        }

        // GTM/Meta InitiateCheckout payload (never breaks checkout)
        $checkoutTracking = null;
        try {
            $checkoutTracking = $this->tracking->beginCheckout($items, $totals);
        } catch (\Throwable $e) {
            report($e);
        }
        $checkoutTrackingKey = $this->tracking->fingerprint($checkoutTracking, 'ic_');

        return view('frontend.checkout.index', compact('items', 'totals', 'addresses', 'checkoutTracking', 'checkoutTrackingKey'));
    }

    public function process(Request $request)
    {
        $emailRules = Auth::check()
            ? ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore(Auth::id())]
            : ['nullable', 'email', 'max:255'];

        $data = $request->validate([
            'shipping_name'          => 'required|string|max:100',
            'shipping_phone'         => 'required|string|max:15',
            'shipping_email'         => $emailRules,
            'shipping_address_line1' => 'required|string|max:200',
            'shipping_address_line2' => 'nullable|string|max:200',
            'shipping_city'          => 'required|string|max:100',
            'shipping_state'         => 'required|string|max:100',
            'shipping_pincode'       => 'required|string|max:10',
            'payment_method'         => 'required|in:razorpay,cod',
            'notes'                  => 'nullable|string|max:500',
        ]);

        $items = $this->cartService->getItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        // Auto-account guest checkout: match existing user by Phone/Email or create & auto-login
        $user = Auth::user();
        if (!$user) {
            $guestSessionId = Session::getId();
            $rawPhone   = trim($data['shipping_phone']);
            $digits     = preg_replace('/\D+/', '', $rawPhone);
            $last10     = strlen($digits) >= 10 ? substr($digits, -10) : $digits;
            $cleanEmail = !empty($data['shipping_email']) ? strtolower(trim($data['shipping_email'])) : null;

            $phoneCandidates = array_values(array_unique(array_filter([
                $rawPhone,
                $digits,
                $last10,
                $last10 ? '+91' . $last10 : null,
            ])));

            $user = User::query()
                ->where(function ($q) use ($phoneCandidates, $cleanEmail) {
                    if (!empty($phoneCandidates)) {
                        $q->whereIn('phone', $phoneCandidates);
                    }
                    if ($cleanEmail) {
                        $q->orWhere('email', $cleanEmail);
                    }
                })
                ->first();

            if (!$user) {
                $user = User::create([
                    'name'      => $data['shipping_name'],
                    'phone'     => $last10 ?: $rawPhone,
                    'email'     => $cleanEmail,
                    'password'  => Hash::make(Str::random(24)),
                    'is_active' => true,
                ]);
            } else {
                if (empty($user->name) && !empty($data['shipping_name'])) {
                    $user->name = $data['shipping_name'];
                }
                if (empty($user->email) && $cleanEmail) {
                    $user->email = $cleanEmail;
                }
                if (empty($user->phone) && ($last10 || $rawPhone)) {
                    $user->phone = $last10 ?: $rawPhone;
                }
                if ($user->isDirty()) {
                    $user->save();
                }
            }

            Auth::login($user, true);
            $this->cartService->mergeTo($user->id, $guestSessionId);
        } else {
            // Save customer's email (and name if not yet set) from checkout onto their account
            if (!empty($data['shipping_email']) && $user->email !== $data['shipping_email']) {
                $user->email = strtolower(trim($data['shipping_email']));
            }
            if (empty($user->name) && !empty($data['shipping_name'])) {
                $user->name = $data['shipping_name'];
            }
            if ($user->isDirty()) {
                $user->save();
            }
        }

        // Save address to customer's address book if not already present
        try {
            $exists = Address::where('user_id', $user->id)
                ->where('address_line1', $data['shipping_address_line1'])
                ->where('pincode', $data['shipping_pincode'])
                ->exists();
            if (!$exists) {
                Address::create([
                    'user_id'       => $user->id,
                    'name'          => $data['shipping_name'],
                    'phone'         => $data['shipping_phone'],
                    'address_line1' => $data['shipping_address_line1'],
                    'address_line2' => $data['shipping_address_line2'] ?? null,
                    'city'          => $data['shipping_city'],
                    'state'         => $data['shipping_state'],
                    'pincode'       => $data['shipping_pincode'],
                    'country'       => 'India',
                    'type'          => 'home',
                    'is_default'    => !$user->addresses()->exists(),
                ]);
            }
        } catch (\Throwable $ignore) {
            // never block order placement if address book save fails
        }

        $isOnline = $data['payment_method'] === 'razorpay';

        // ---- 1) create order (stock check + deduction inside one DB transaction) ----
        try {
            $this->orderService->expireStaleUnpaid((int) $user->id);

            $order = $this->orderService->createFromCart(array_merge(
                $data,
                [
                    'user_id'     => $user->id,
                    'coupon_code' => session('coupon_code'),
                ]
            ), clearCart: !$isOnline);
        } catch (CheckoutException $e) {
            // message is written for customers (out of stock etc.)
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            $this->logError('create_order', $e, ['payment_method' => $data['payment_method']]);
            return redirect()->route('checkout.index')->withInput()->with('error', self::GENERIC_ERROR);
        }

        // ---- 2) COD finished ----
        if (!$isOnline) {
            session()->forget('coupon_code');

            return redirect()->route('checkout.success', $order->order_number)
                ->with('success', 'Order placed successfully!');
        }

        // ---- 3) Online payment: create Razorpay order ----
        try {
            $rpData = $this->paymentService->createRazorpayOrder($order);
        } catch (\Throwable $e) {
            $this->logError('razorpay_create_order', $e, ['order_number' => $order->order_number]);

            // give stock/coupon back, cart is still intact
            $this->orderService->releaseUnpaid($order, 'Razorpay order creation failed');

            return redirect()->route('checkout.index')->withInput()->with(
                'error',
                'Online payment is temporarily unavailable. No money was deducted. Please try again in a minute or choose Cash on Delivery.'
            );
        }

        return view('frontend.checkout.razorpay', compact('order', 'rpData'));
    }

    /** Customer clicked "Retry Payment" for an unpaid order (same order, new Razorpay order id). */
    public function retry(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->order_number);
        }

        if ($order->payment_method !== 'razorpay' || $order->status !== 'pending') {
            return redirect()->route('cart.index')->with('error', 'This order can no longer be paid. Please place a new order.');
        }

        try {
            $rpData = $this->paymentService->createRazorpayOrder($order);
        } catch (\Throwable $e) {
            $this->logError('razorpay_retry', $e, ['order_number' => $order->order_number]);
            return redirect()->route('checkout.failure', ['order' => $order->order_number])
                ->with('error', 'Payment gateway is not reachable right now. Please try again in a minute.');
        }

        return view('frontend.checkout.razorpay', compact('order', 'rpData'));
    }

    public function razorpayCallback(Request $request)
    {
        $rpOrderId = $request->input('razorpay_order_id');
        $payment   = Payment::with('order')->where('razorpay_order_id', $rpOrderId)->first();

        // unknown id, or somebody else's payment
        if (!$payment || (int) $payment->user_id !== (int) Auth::id()) {
            Log::channel('payments')->warning('Callback for unknown/foreign payment', [
                'razorpay_order_id' => $rpOrderId,
                'user_id'           => Auth::id(),
            ]);
            return redirect()->route('checkout.failure')->with('error', 'We could not find this payment. If money was deducted, please contact us.');
        }

        $success = $this->paymentService->verifyAndCapture($request->all());

        if ($success) {
            // cart + coupon cleared only now (payment confirmed)
            try {
                $this->cartService->clear();
                session()->forget('coupon_code');
            } catch (\Throwable $e) {
                $this->logError('clear_cart_after_payment', $e);
            }

            return redirect()->route('checkout.success', $payment->order->order_number)
                ->with('success', 'Payment successful!');
        }

        // NOTE: do NOT say "no amount charged" here - money may have been deducted.
        return redirect()->route('checkout.failure', ['order' => $payment->order->order_number])
            ->with('error', 'We could not confirm your payment yet. If money was deducted, your order will be confirmed automatically or the amount refunded.');
    }

    /** Called by the payment page JS when Razorpay reports payment.failed (only logs, no DB change). */
    public function razorpayFailed(Request $request)
    {
        try {
            Log::channel('payments')->warning('Razorpay popup: payment attempt failed', [
                'user_id'      => Auth::id(),
                'order_number' => Str::limit((string) $request->input('order_number'), 40, ''),
                'code'         => Str::limit((string) $request->input('code'), 100, ''),
                'description'  => Str::limit((string) $request->input('description'), 300, ''),
                'source'       => Str::limit((string) $request->input('source'), 100, ''),
                'step'         => Str::limit((string) $request->input('step'), 100, ''),
                'reason'       => Str::limit((string) $request->input('reason'), 100, ''),
                'payment_id'   => Str::limit((string) $request->input('payment_id'), 100, ''),
                'rp_order_id'  => Str::limit((string) $request->input('rp_order_id'), 100, ''),
                'user_agent'   => Str::limit((string) $request->userAgent(), 200, ''),
            ]);
        } catch (\Throwable $e) {
            // ignore
        }

        return response()->noContent();
    }

    public function success(string $orderNumber)
    {
        $order = \App\Models\Order::where('order_number', $orderNumber)
        ->where('user_id', Auth::id())
        ->with([
            'items.product',
            'payment',
        ])
        ->firstOrFail();

        //     dd($order);
        // exit;

        // GTM/Meta Purchase payload: only for paid/COD-placed orders, and only ONCE per order
        $purchaseTracking = $this->tracking->claimPurchase($order);

        return view('frontend.checkout.success', compact('order', 'purchaseTracking'));
    }

    public function failure(Request $request)
    {
        $order = null;

        if ($request->filled('order')) {
            $order = Order::where('order_number', $request->query('order'))
                ->where('user_id', Auth::id())
                ->first();
        }

        // already paid (e.g. webhook confirmed it) -> go straight to success
        if ($order && $order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->order_number);
        }

        return view('frontend.checkout.failure', compact('order'));
    }
}
