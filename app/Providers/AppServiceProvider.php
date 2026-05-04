<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Gate::define('role', function ($user, $roles) {
            if (!is_array($roles)) {
                $roles = [$roles];
            }
            
            // Allow Guest if table_number is set and 'user' role is allowed
            if (!$user && session('table_number') && in_array('user', $roles)) {
                return true;
            }

            return $user && in_array($user->role, $roles);
        });
    }
}
