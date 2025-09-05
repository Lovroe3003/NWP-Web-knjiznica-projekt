<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('manage-users', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-books', function (User $user) {
            return in_array($user->role, ['admin', 'librarian']);
        });

        Gate::define('manage-loans', function (User $user) {
            return in_array($user->role, ['admin', 'librarian']);
        });

        Gate::define('view-catalog', function (User $user) {
            return in_array($user->role, ['admin', 'librarian', 'member']);
        });
    }
}
