<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        return $user->isAdmin() || $conversation->trader_id === $user->id;
    }

    public function manage(User $user, Conversation $conversation): bool
    {
        return $this->view($user, $conversation);
    }
}
