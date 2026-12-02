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
        ->middleware('can:view-dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', fn () => redirect()->route('dashboard'))
            ->name('dashboard')
            ->middleware('can:view-admin-dashboard');
        Route::get('/edit/profile', [UserSetingController::class, 'edit'])->name('edit.profile');
        Route::patch('/update/profile', [UserSetingController::class, 'update'])->name('update.profile');

        Route::resource('role', RoleController::class)->except('show');
        Route::get('role/{role}/permissions', [RoleController::class, 'editPermissions'])
            ->name('role.permissions.edit');
        Route::put('role/{role}/permissions', [RoleController::class, 'updatePermissions'])
            ->name('role.permissions.update');

        Route::resource('user', UserController::class)->except('show');
        Route::get('user/{user}/roles', [UserController::class, 'editRoles'])
            ->name('user.roles.edit');
        Route::put('user/{user}/roles', [UserController::class, 'updateRoles'])
            ->name('user.roles.update');
        Route::resource('permission', PermissionController::class)->except('show');
    });

    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', fn () => redirect()->route('dashboard'))
            ->name('dashboard')
            ->middleware('can:view-dosen-dashboard');
        Route::get('/edit/profile', [UserSetingController::class, 'edit'])->name('edit.profile');
        Route::patch('/update/profile', [UserSetingController::class, 'update'])->name('update.profile');
    });

    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', fn () => redirect()->route('dashboard'))
            ->name('dashboard')
            ->middleware('can:view-mahasiswa-dashboard');
        Route::get('/edit/profile', [UserSetingController::class, 'edit'])->name('edit.profile');
        Route::patch('/update/profile', [UserSetingController::class, 'update'])->name('update.profile');
    });


});

