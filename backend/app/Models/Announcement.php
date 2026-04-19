<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'message', 'starts_at', 'expires_at'];

    protected $casts = [
        'title'      => 'array',
        'message'    => 'array',
        'starts_at'  => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
        })->where(function ($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
        });
    }

    public function getTranslatedTitle(string $locale = 'en'): string
    {
        return $this->title[$locale] ?? $this->title['en'] ?? '';
    }

    public function getTranslatedMessage(string $locale = 'en'): string
    {
        return $this->message[$locale] ?? $this->message['en'] ?? '';
    }
}
