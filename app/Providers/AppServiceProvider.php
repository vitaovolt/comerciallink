<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrar Gate para verificação de permissões
        Gate::define('permission', function ($user, string $permission) {
            return $user->hasPermission($permission);
        });

        // Registrar Gate para verificação de roles
        Gate::define('role', function ($user, string $role) {
            return $user->hasRole($role);
        });
    }
}
