<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVisibility extends Model
{
    protected $table = 'product_visibility';

    protected $fillable = ['product_id', 'trader_id', 'trader_segment_id'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function trader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trader_id');
    }

    public function segment(): BelongsTo
    {
        return $this->belongsTo(TraderSegment::class, 'trader_segment_id');
    }
}
