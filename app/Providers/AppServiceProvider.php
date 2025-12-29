<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        // Super Admin bypass
        Gate::before(function (?User $user) {
            return $user && $user->role === 1 ? true : null;
        });
        Gate::define('permission', function (?User $user, ?string $permission) {

            // 🔐 If user OR permission missing → deny safely
            if (!$user || !$permission) {
                return false;
            }

            logger()->info('Gate check', [
                'user_id'    => $user->id,
                'role'       => $user->role,
                'permission' => $permission
            ]);

            return $user->hasPermission($permission);
        });

        // Permission gate
        Gate::define('permission', function (?User $user, string $permission) {

            // IMPORTANT: user may be null when using `can()` in routes
            if (!$user) {
                return false;
            }

            return $user->hasPermission($permission);
        });
    }
}
