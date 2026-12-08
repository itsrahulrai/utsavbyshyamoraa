<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Builds GTM dataLayer payloads for e-commerce tracking (Meta Pixel via GTM + GA4-compatible).
 *
 * Every payload has the same shape:
 *   [
 *     'event'     => 'view_item' | 'add_to_cart' | 'begin_checkout' | 'purchase',
 *     'event_id'  => unique id (Meta eventID, used for dedupe / future Conversions API),
 *     'ecommerce' => GA4-style object (currency, value, items[], transaction_id ...),
 *     'meta'      => Meta Pixel ready params (content_ids, contents, value, currency ...),
 *   ]
 *
 * Prices are ALWAYS read from the database (product / variant / order), never from the browser,
 * so one setup works for every product regardless of price.
 */
class TrackingService
{
    public const CURRENCY = 'INR';

    /** Purchase is never sent for orders older than this (stale success-page URLs, old history). */
    private const PURCHASE_MAX_AGE_HOURS = 48;

    /* ------------------------------------------------------------------ */
    /*  ViewContent  (dataLayer: view_item)                                */
    /* ------------------------------------------------------------------ */
    public function viewItem(Product $product): array
    {
        $price = $this->money($product->effective_price);
        $item  = $this->item($product, null, 1, $price);

        return $this->build('view_item', (string) Str::uuid(), [$item], $price);
    }

    /* ------------------------------------------------------------------ */
    /*  AddToCart  (dataLayer: add_to_cart)                                */
    /* ------------------------------------------------------------------ */
    public function addToCart(int $productId, ?int $variantId, int $quantity): ?array
    {
        $product = Product::with('category')->find($productId);
        if (!$product) {
            return null;
        }

        // Same variant/price logic the cart itself uses (Cart::getEffectivePriceAttribute)
        $variant   = $variantId ? ProductVariant::find($variantId) : null;
        $quantity  = max(1, $quantity);
        $unitPrice = $this->money($variant ? $variant->effective_price : $product->effective_price);
        $item      = $this->item($product, $variant, $quantity, $unitPrice);

        return $this->build('add_to_cart', (string) Str::uuid(), [$item], $unitPrice * $quantity);
    }

    /* ------------------------------------------------------------------ */
    /*  InitiateCheckout  (dataLayer: begin_checkout)                      */
    /* ------------------------------------------------------------------ */
    public function beginCheckout(Collection $cartItems, array $totals): ?array
    {
        if ($cartItems->isEmpty()) {
            return null;
        }

        $cartItems->loadMissing('product.category', 'productVariant');

        $items = $cartItems->map(fn ($c) => $this->item(
            $c->product,
            $c->productVariant,
            (int) $c->quantity,
            $this->money($c->effective_price)
        ))->values()->all();

        // value = what the customer is about to pay (same basis as Purchase value)
        return $this->build('begin_checkout', (string) Str::uuid(), $items, (float) ($totals['total'] ?? 0));
    }

    /* ------------------------------------------------------------------ */
    /*  Purchase  (dataLayer: purchase)  – fires at most ONCE per order    */
    /* ------------------------------------------------------------------ */
    public function claimPurchase(Order $order): ?array
    {
        try {
            $this->ensureColumn();

            // 1) Only genuinely successful orders:
            //    - Razorpay  -> payment verified (payment_status = paid)
            //    - COD       -> order placed
            $successful = $order->payment_method === 'cod' || $order->payment_status === 'paid';
            $dead       = in_array($order->status, ['cancelled', 'returned', 'refunded'], true)
                       || in_array($order->payment_status, ['failed', 'refunded'], true);

            if (!$successful || $dead) {
                return null;
            }

            // 2) Freshness guard (old success-page URLs from browser history never fire)
            if ($order->created_at && $order->created_at->lt(now()->subHours(self::PURCHASE_MAX_AGE_HOURS))) {
                return null;
            }

            // 3) Atomic "claim": only the first request that flips NULL -> timestamp wins.
            //    Refresh / back button / double tab => 0 rows updated => no second Purchase.
            $claimed = DB::table('orders')
                ->where('id', $order->id)
                ->whereNull('purchase_tracked_at')
                ->update(['purchase_tracked_at' => now()]);

            if ($claimed !== 1) {
                return null;
            }

            return $this->purchase($order);
        } catch (\Throwable $e) {
            // Tracking must NEVER break the order success page.
            report($e);
            return null;
        }
    }

    /**
     * Self-healing: if the migration was not run, add the column (and backfill old orders) once.
     * Additive only. Running `php artisan migrate` / the SQL file later is still safe (IF NOT EXISTS checks).
     */
    private function ensureColumn(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        if (Schema::hasColumn('orders', 'purchase_tracked_at')) {
            return;
        }

        Schema::table('orders', function ($table) {
            $table->timestamp('purchase_tracked_at')->nullable()->after('delivered_at');
        });

        DB::table('orders')
            ->whereNull('purchase_tracked_at')
            ->update(['purchase_tracked_at' => DB::raw('COALESCE(created_at, NOW())')]);
    }

    private function purchase(Order $order): array
    {
        $order->loadMissing('items.product.category');

        $items = $order->items->map(function ($row) {
            $qty = max(1, (int) $row->quantity);

            return [
                'item_id'       => (string) $row->product_id,
                'item_name'     => $row->product_name,
                'item_variant'  => $row->variant_label,
                'item_category' => $row->product?->category?->name,
                'price'         => $this->money(((float) $row->total) / $qty), // actual charged unit price
                'quantity'      => $qty,
            ];
        })->values()->all();

        return $this->build(
            'purchase',
            'purchase_' . $order->order_number,            // deterministic => safe for Meta dedupe / CAPI
            $items,
            (float) $order->total,                          // revenue = order total (incl. shipping, after discount)
            [
                'ecommerce' => [
                    'transaction_id' => $order->order_number,
                    'shipping'       => $this->money($order->shipping_charge),
                    'tax'            => $this->money($order->tax_amount),
                    'coupon'         => $order->coupon_code,
                ],
                'meta' => [
                    'order_id' => $order->order_number,
                ],
            ]
        );
    }

    /** Stable fingerprint of a payload's cart – used for "once per cart state" browser guards. */
    public function fingerprint(?array $payload, string $prefix): ?string
    {
        if (!$payload) {
            return null;
        }

        return $prefix . md5(json_encode([
            $payload['ecommerce']['items'] ?? [],
            $payload['ecommerce']['value'] ?? 0,
        ]));
    }

    /* ------------------------------------------------------------------ */
    /*  Internals                                                          */
    /* ------------------------------------------------------------------ */
    private function item(Product $product, ?ProductVariant $variant, int $qty, float $unitPrice): array
    {
        return [
            'item_id'       => (string) $product->id,
            'item_name'     => $product->name,
            'item_variant'  => $variant?->label,
            'item_category' => $product->category?->name,
            'price'         => $unitPrice,
            'quantity'      => $qty,
        ];
    }

    private function build(string $event, string $eventId, array $items, float $value, array $extra = []): array
    {
        $value = $this->money($value);

        $ecommerce = array_merge([
            'currency' => self::CURRENCY,
            'value'    => $value,
            'items'    => $items,
        ], $extra['ecommerce'] ?? []);

        $meta = array_merge([
            'content_type' => 'product',
            'content_ids'  => array_column($items, 'item_id'),
            'contents'     => array_map(fn ($i) => [
                'id'         => $i['item_id'],
                'quantity'   => $i['quantity'],
                'item_price' => $i['price'],
            ], $items),
            'content_name' => Str::limit(implode(', ', array_column($items, 'item_name')), 250, ''),
            'num_items'    => array_sum(array_column($items, 'quantity')),
            'value'        => $value,
            'currency'     => self::CURRENCY,
        ], $extra['meta'] ?? []);

        if (count($items) === 1 && !empty($items[0]['item_category'])) {
            $meta['content_category'] = $items[0]['item_category'];
        }

        return [
            'event'     => $event,
            'event_id'  => $eventId,
            'ecommerce' => $ecommerce,
            'meta'      => $meta,
        ];
    }

    private function money($amount): float
    {
        return round((float) $amount, 2);
    }
}
