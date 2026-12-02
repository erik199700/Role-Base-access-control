<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class AdminDashboard extends Controller
{
    public function index(): View
    {
        // Gate memungkinkan satu dashboard bersama menampilkan bagian sesuai permission tiap role.
        $canViewAdminDashboard = Gate::allows('view-admin-dashboard');
        $canViewDosenDashboard = Gate::allows('view-dosen-dashboard');
        $canViewMahasiswaDashboard = Gate::allows('view-mahasiswa-dashboard');
        $counts = [];

        if ($canViewAdminDashboard) {
            // Statistik pengelolaan hanya diambil untuk pengguna yang berhak atas dashboard admin.
            $counts = (array) DB::query()
                ->selectSub(User::query()->selectRaw('count(*)'), 'users')
                ->selectSub(Role::query()->selectRaw('count(*)'), 'roles')
                ->selectSub(Permission::query()->selectRaw('count(*)'), 'permissions')
                ->first();
        }

        return view('admin.dashboard', compact(
            'canViewAdminDashboard',
            'canViewDosenDashboard',
            'canViewMahasiswaDashboard',
            'counts',
        ));
    }
}
