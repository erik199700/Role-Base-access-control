<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;

class AdminDashboard extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'users' => User::query()->count(),
                'roles' => Role::query()->count(),
                'permissions' => Permission::query()->count(),
            ],
        ]);
    }
}
