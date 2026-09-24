<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'total_amount',
        'payment_status',
        'order_type',
        'gst_invoice_number',
        'payment_method',
        'advance_amount',
        'remaining_amount',
        'coupon_code',
        'coupon_discount',
        'shipping_address',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'coupon_discount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
