<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'coupon_id',
        'shipping_name', 'shipping_phone', 'shipping_address_line1',
        'shipping_address_line2', 'shipping_city', 'shipping_state',
        'shipping_pincode', 'shipping_country',
        'subtotal', 'shipping_charge', 'tax_amount', 'discount_amount', 'total',
        'coupon_code', 'status', 'payment_method', 'payment_status',
        'notes', 'tracking_number', 'shipping_partner', 'delivered_at',
    ];

    protected $casts = [
        'subtotal'        => 'decimal:2',
        'shipping_charge' => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total'           => 'decimal:2',
        'delivered_at'    => 'datetime',
    ];

    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
    public function coupon(): BelongsTo    { return $this->belongsTo(Coupon::class); }
    public function items(): HasMany       { return $this->hasMany(OrderItem::class); }
    public function payment(): HasOne      { return $this->hasOne(Payment::class); }
    public function returnRequest(): HasOne { return $this->hasOne(ReturnRequest::class); }

    public static function generateOrderNumber(): string
    {
        return 'US-' . strtoupper(substr(uniqid(), -6)) . '-' . date('Ymd');
    }

    public function getStatusBadgeAttribute(): string
    {
        $base = 'display:inline-flex;align-items:center;gap:5px;border-radius:999px;padding:4px 10px;font-size:0.72rem;font-weight:700;line-height:1.1;';
        return match($this->status) {
            'pending'          => '<span style="' . $base . 'background:#FEF3C7;color:#92400E;border:1px solid #FDE68A;">Pending</span>',
            'confirmed'        => '<span style="' . $base . 'background:#E0F2FE;color:#075985;border:1px solid #BAE6FD;">Confirmed</span>',
            'processing'       => '<span style="' . $base . 'background:#EEF2FF;color:#3730A3;border:1px solid #C7D2FE;">Processing</span>',
            'shipped'          => '<span style="' . $base . 'background:#F3E8FF;color:#6B21A8;border:1px solid #E9D5FF;">Shipped</span>',
            'out_for_delivery' => '<span style="' . $base . 'background:#CCFBF1;color:#115E59;border:1px solid #99F6E4;">Out for Delivery</span>',
            'delivered'        => '<span style="' . $base . 'background:#DCFCE7;color:#166534;border:1px solid #BBF7D0;">Delivered</span>',
            'cancelled'        => '<span style="' . $base . 'background:#FFE4E6;color:#9F1239;border:1px solid #FECDD3;">Cancelled</span>',
            'returned'         => '<span style="' . $base . 'background:#F1F5F9;color:#334155;border:1px solid #CBD5E1;">Returned</span>',
            'refunded'         => '<span style="' . $base . 'background:#F5F5F4;color:#44403C;border:1px solid #D6D3D1;">Refunded</span>',
            default            => '<span style="' . $base . 'background:#F5F5F4;color:#44403C;border:1px solid #D6D3D1;">' . ucfirst($this->status) . '</span>',
        };
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    public function canBeReturned(): bool
    {
        return $this->status === 'delivered' && $this->delivered_at
            && $this->delivered_at->diffInDays(now()) <= 7;
    }
}
