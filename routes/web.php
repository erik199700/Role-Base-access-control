<?php

use App\Http\Controllers\Admin\AdminDashboard;
use App\Http\Controllers\Admin\Permission\PermissionController;
use App\Http\Controllers\Admin\Role\RoleController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\Admin\UserSetingController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth.regis');
    });
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginStore'])->name('login.store');

    Route::get('/register', [AuthController::class, 'registrasi'])->name('registrasi');
    Route::post('/register', [AuthController::class, 'registrasiStore'])
        ->middleware('throttle:6,1')
        ->name('registrasi.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AdminDashboard::class, 'index'])
        ->name('dashboard')
        ->middleware('permission:view-admin-dashboard|view-dosen-dashboard|view-mahasiswa-dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', fn () => redirect()->route('dashboard'))
            ->name('dashboard')
            ->middleware('permission:view-admin-dashboard');
        Route::get('/edit/profile', [UserSetingController::class, 'edit'])->name('edit.profile')->middleware('permission:setting-profiles');
        Route::patch('/update/profile', [UserSetingController::class, 'update'])->name('update.profile')
            ->middleware('permission:update-profiles');

        Route::resource('role', RoleController::class)->middleware('permission')->except('show');
        Route::get('role/{role}/permissions', [RoleController::class, 'editPermissions'])
            ->middleware('permission:role-edit-permission')
            ->name('role.permissions.edit');
        Route::put('role/{role}/permissions', [RoleController::class, 'updatePermissions'])
            ->middleware('permission:role-update-permission')
            ->name('role.permissions.update');

        Route::resource('user', UserController::class)->middleware('permission')->except('show');
        Route::get('user/{user}/roles', [UserController::class, 'editRoles'])
            ->middleware('permission:user-edit-role')
            ->name('user.roles.edit');
        Route::put('user/{user}/roles', [UserController::class, 'updateRoles'])
            ->middleware('permission:user-update-role')
            ->name('user.roles.update');
        Route::resource('permission', PermissionController::class)->middleware('permission')->except('show');
    });

    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', fn () => redirect()->route('dashboard'))
            ->name('dashboard')
            ->middleware('permission:view-dosen-dashboard');
        Route::get('/edit/profile', [UserSetingController::class, 'edit'])->name('edit.profile')->middleware('permission:setting-profiles');
        Route::patch('/update/profile', [UserSetingController::class, 'update'])->name('update.profile')->middleware('permission:update-profiles');
    });

    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', fn () => redirect()->route('dashboard'))
            ->name('dashboard')
            ->middleware('permission:view-mahasiswa-dashboard');
        Route::get('/edit/profile', [UserSetingController::class, 'edit'])->name('edit.profile')->middleware('permission:setting-profiles');
        Route::patch('/update/profile', [UserSetingController::class, 'update'])->name('update.profile')->middleware('permission:update-profiles');
    });


});

