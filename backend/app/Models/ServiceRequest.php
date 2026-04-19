<?php

namespace App\Models;

use App\Enums\ServiceRequestStatus;
use App\Enums\ServiceRequestType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceRequest extends Model
{
    protected $fillable = [
        'trader_id',
        'product_id',
        'service_type',
        'status',
        'request_details',
        'admin_notes',
    ];

    protected $casts = [
        'service_type'    => ServiceRequestType::class,
        'status'          => ServiceRequestStatus::class,
        'request_details' => 'array',
    ];

    public function trader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trader_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function languages(): HasMany
    {
        return $this->hasMany(ServiceRequestLanguage::class);
    }

    public function commercialContent(): HasOne
    {
        return $this->hasOne(CommercialContent::class);
    }

    public function adCampaign(): HasOne
    {
        return $this->hasOne(AdCampaign::class);
    }

    public function productPromotion(): HasOne
    {
        return $this->hasOne(ProductPromotion::class);
    }

    public function canTransitionTo(ServiceRequestStatus $newStatus): bool
    {
        $allowed = [
            ServiceRequestStatus::Pending->value    => [ServiceRequestStatus::Reviewing, ServiceRequestStatus::Rejected],
            ServiceRequestStatus::Reviewing->value  => [ServiceRequestStatus::Approved, ServiceRequestStatus::Rejected],
            ServiceRequestStatus::Approved->value   => [ServiceRequestStatus::InProgress],
            ServiceRequestStatus::InProgress->value => [ServiceRequestStatus::Completed],
        ];

        return in_array($newStatus, $allowed[$this->status->value] ?? []);
    }
}
