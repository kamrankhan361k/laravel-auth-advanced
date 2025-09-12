<?php

namespace App\Providers;

use App\Models\Post;
use App\Policies\PostPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Post::class => PostPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        // Define Gates
        Gate::define('manage-users', function ($user) {
            return $user->hasPermission('manage-users');
        });

        Gate::define('manage-roles', function ($user) {
            return $user->hasPermission('manage-roles');
        });

        Gate::define('manage-permissions', function ($user) {
            return $user->hasPermission('manage-permissions');
        });
    }
}
