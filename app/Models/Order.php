<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id',
        'customer_name', 'customer_phone', 'customer_email',
        'shipping_address', 'shipping_city', 'shipping_province',
        'shipping_postal_code', 'destination_id',
        'courier', 'courier_service', 'total_weight', 'shipping_cost', 'tracking_number',
        'subtotal', 'discount', 'unique_code', 'grand_total',
        'payment_method', 'bank_target', 'status',
        'hold_expires_at', 'paid_at', 'shipped_at', 'completed_at', 'notes',
    ];

    protected $casts = [
        'hold_expires_at' => 'datetime',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'completed_at' => 'datetime',
        'subtotal' => 'integer',
        'shipping_cost' => 'integer',
        'discount' => 'integer',
        'unique_code' => 'integer',
        'grand_total' => 'integer',
    ];

    public const STOCK_HELD_STATUSES = ['pending', 'awaiting_confirmation'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function confirmations(): HasMany
    {
        return $this->hasMany(PaymentConfirmation::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class);
    }

    public function isStockHeld(): bool
    {
        return in_array($this->status, self::STOCK_HELD_STATUSES, true);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }
}
