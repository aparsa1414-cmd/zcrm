<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'company_name',
        'country',
        'tax_id',
        'phone',
        'preferred_language',
        'notes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'notes',
    ];

    protected $casts = [
        'role'      => UserRole::class,
        'status'    => UserStatus::class,
        'password'  => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isTrader(): bool
    {
        return $this->role === UserRole::Trader;
    }

    public function isApproved(): bool
    {
        return $this->status === UserStatus::Approved;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'trader_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'trader_id');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'trader_id');
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'trader_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function segments(): BelongsToMany
    {
        return $this->belongsToMany(TraderSegment::class, 'trader_segment_members', 'user_id', 'trader_segment_id')
            ->withTimestamps();
    }
}
