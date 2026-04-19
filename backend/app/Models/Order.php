<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trader_id',
        'type',
        'status',
        'notes',
        'admin_response',
        'preferred_delivery_date',
    ];

    protected $casts = [
        'type'                   => OrderType::class,
        'status'                 => OrderStatus::class,
        'preferred_delivery_date' => 'date',
    ];

    public function trader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trader_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(OrderReceipt::class);
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', OrderStatus::Pending);
    }

    public function canTransitionTo(OrderStatus $newStatus): bool
    {
        $allowed = [
            OrderStatus::Pending->value    => [OrderStatus::Processing, OrderStatus::Cancelled, OrderStatus::Rejected],
            OrderStatus::Processing->value => [OrderStatus::Paid, OrderStatus::Cancelled],
            OrderStatus::Paid->value       => [OrderStatus::Shipped],
            OrderStatus::Shipped->value    => [OrderStatus::Completed],
        ];

        return in_array($newStatus, $allowed[$this->status->value] ?? []);
    }
}
