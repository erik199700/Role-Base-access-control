<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('components.sidebar', function ($view) {
            $user = auth()->user();

            // Sidebar hanya memakai slug untuk menampilkan menu; route tetap mengotorisasi aksesnya.
            $permission = $user ? $user->getPermissionSlugs() : collect();
            $view->with('userPermissions', $permission);
        });
    }
}
