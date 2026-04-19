<?php

namespace App\Policies;

use App\Models\CommercialContent;
use App\Models\User;

class CommercialContentPolicy
{
    public function view(User $user, CommercialContent $content): bool
    {
        return $user->isAdmin() || $content->serviceRequest->trader_id === $user->id;
    }
}
