<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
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
        // Dashboard bukan resource model, jadi aksesnya didefinisikan sebagai Gate.
        $dashboardAbilities = [
            'view-admin-dashboard',
            'view-dosen-dashboard',
            'view-mahasiswa-dashboard',
        ];

        foreach ($dashboardAbilities as $ability) {
            Gate::define($ability, fn (User $user): bool => $user->hasPermissionTo($ability));
        }

        // Dashboard bersama dapat dibuka bila satu saja permission dashboard dimiliki.
        Gate::define(
            'view-dashboard',
            fn (User $user): bool => $user->hasAnyPermissionTo($dashboardAbilities)
        );

        RedirectIfAuthenticated::redirectUsing(function (Request $request): string {
            $user = $request->user();
            abort_unless($user instanceof User, 403, 'Pengguna yang login tidak valid.');

            // Pengguna yang sudah login selalu kembali ke dashboard bersama.
            return route($user->getDashboardRouteName());
        });
    }
}
