<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Policies\Admin\Permission\PermissionPolicy;
use App\Policies\Admin\Role\RolePolicy;
use App\Policies\Admin\User\UserPolicy;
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
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);

        RedirectIfAuthenticated::redirectUsing(function (Request $request): string {
            $user = $request->user();
            abort_unless($user instanceof User, 403, 'Pengguna yang login tidak valid.');

            return route($user->getDashboardRouteName());
        });
    }
}
