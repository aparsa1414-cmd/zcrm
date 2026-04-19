<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TraderSegment extends Model
{
    protected $fillable = ['name', 'description'];

    public function traders(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'trader_segment_members', 'trader_segment_id', 'user_id')
            ->withTimestamps();
    }
}
