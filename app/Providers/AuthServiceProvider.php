<?php

namespace App\Providers;

use App\Models\{Company, Order, Product, Message, Memory};
use App\Policies\{CompanyPolicy, OrderPolicy, ProductPolicy, MessagePolicy, MemoryPolicy};
use App\Enums\UserRole;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Company::class => CompanyPolicy::class,
        Order::class   => OrderPolicy::class,
        Product::class => ProductPolicy::class,
        Message::class => MessagePolicy::class,
        Memory::class  => MemoryPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Shortcut: il superadmin può tutto, subito.
        Gate::before(function ($user, $ability) {
            return $user->role === UserRole::superadmin ? true : null;
        });
    }
}
