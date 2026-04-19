<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function manageTrader(User $user, User $trader): bool
    {
        return $user->isAdmin() && $trader->isTrader();
    }
}
