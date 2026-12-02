<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboard extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403, 'Pengguna yang login tidak valid.');

        $canViewAdminDashboard = $user->hasPermissionTo('view-admin-dashboard');
        $counts = [];

        if ($canViewAdminDashboard) {
            $counts = (array) DB::query()
                ->selectSub(User::query()->selectRaw('count(*)'), 'users')
                ->selectSub(Role::query()->selectRaw('count(*)'), 'roles')
                ->selectSub(Permission::query()->selectRaw('count(*)'), 'permissions')
                ->first();
        }

        return view('admin.dashboard', compact('canViewAdminDashboard', 'counts'));
    }
}
