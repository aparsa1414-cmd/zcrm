<?php

namespace App\Models;

use App\Enums\ReceiptStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OrderReceipt extends Model
{
    protected $fillable = [
        'order_id',
        'file_path',
        'mime_type',
        'file_size',
        'disk',
        'amount',
        'currency',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'status'    => ReceiptStatus::class,
        'amount'    => 'decimal:2',
        'file_size' => 'integer',
    ];

    protected $appends = ['url'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->file_path);
    }
}
