<?php

namespace App\Models;

use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trader_id',
        'category_id',
        'title',
        'description',
        'base_price',
        'margin_percentage',
        'final_price',
        'currency',
        'moq',
        'unit',
        'specifications',
        'origin_country',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'title'             => 'array',
        'description'       => 'array',
        'unit'              => 'array',
        'specifications'    => 'array',
        'base_price'        => 'decimal:2',
        'margin_percentage' => 'decimal:2',
        'final_price'       => 'decimal:2',
        'status'            => ProductStatus::class,
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if ($product->base_price && $product->margin_percentage !== null) {
                $product->final_price = $product->base_price + ($product->base_price * $product->margin_percentage / 100);
            }
        });
    }

    public function trader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trader_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ProductMedia::class);
    }

    public function primaryMedia()
    {
        return $this->hasOne(ProductMedia::class)->where('is_primary', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(ProductPromotion::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    /**
     * Visibility rules — if none exist, product is visible to all traders.
     */
    public function visibilityRules(): HasMany
    {
        return $this->hasMany(ProductVisibility::class);
    }

    public function getTranslatedTitle(string $locale = 'en'): string
    {
        return $this->title[$locale] ?? $this->title['en'] ?? '';
    }

    public function scopeApproved($query)
    {
        return $query->where('status', ProductStatus::Approved);
    }

    public function scopePending($query)
    {
        return $query->where('status', ProductStatus::Pending);
    }

    /**
     * Scope: only return products that the given trader is allowed to see.
     * Rules: open products (no visibility rows) + products explicitly granted.
     */
    public function scopeVisibleToTrader($query, User $trader)
    {
        return $query->where(function ($q) use ($trader) {
            // Products with no visibility restrictions
            $q->whereDoesntHave('visibilityRules')
              // OR products explicitly granted to this trader
              ->orWhereHas('visibilityRules', function ($vq) use ($trader) {
                  $vq->where('trader_id', $trader->id);
              })
              // OR products granted to a segment this trader belongs to
              ->orWhereHas('visibilityRules', function ($vq) use ($trader) {
                  $vq->whereHas('segment', function ($sq) use ($trader) {
                      $sq->whereHas('traders', fn($tq) => $tq->where('users.id', $trader->id));
                  });
              });
        });
    }
}
