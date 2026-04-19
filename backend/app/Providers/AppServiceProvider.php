<?php

namespace App\Providers;

use App\Models\CommercialContent;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Policies\CommercialContentPolicy;
use App\Policies\ConversationPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\ServiceRequestPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(ServiceRequest::class, ServiceRequestPolicy::class);
        Gate::policy(Conversation::class, ConversationPolicy::class);
        Gate::policy(CommercialContent::class, CommercialContentPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
