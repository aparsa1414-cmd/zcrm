<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommercialContent extends Model
{
    protected $fillable = [
        'service_request_id',
        'title',
        'content',
        'seo_keywords',
        'status',
    ];

    protected $casts = [
        'title'        => 'array',
        'content'      => 'array',
        'seo_keywords' => 'array',
    ];

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }
}
