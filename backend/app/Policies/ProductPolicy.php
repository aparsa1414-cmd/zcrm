<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function manage(User $user, Product $product): bool
    {
        return $user->isAdmin() || $product->trader_id === $user->id;
    }

    public function viewPublic(?User $user, Product $product): bool
    {
        if ($product->status->value !== 'approved') {
            return false;
        }

        if (!$user || !$user->isTrader()) {
            return true;
        }

        $hasRestrictions = $product->visibilityRules()->exists();

        if (!$hasRestrictions) {
            return true;
        }

        return $product->visibilityRules()
            ->where(function ($query) use ($user) {
                $query->where('trader_id', $user->id)
                    ->orWhereHas('segment', function ($segmentQuery) use ($user) {
                        $segmentQuery->whereHas('traders', fn ($traderQuery) => $traderQuery->where('users.id', $user->id));
                    });
            })
            ->exists();
    }
}
