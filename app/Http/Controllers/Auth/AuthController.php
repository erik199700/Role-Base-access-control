<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginUserRequest;
use App\Http\Requests\Auth\RegistrasiUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function registrasi(): View
    {
        return view('auth.regis');
    }

    public function registrasiStore(RegistrasiUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Pembuatan akun dan pemberian role harus berhasil bersama-sama atau dibatalkan bersama-sama.
        $user = DB::transaction(function () use ($validated): User {
            $mahasiswaRole = Role::where('slug', 'mahasiswa')->first();

            if (! $mahasiswaRole) {
                abort(500, 'Role mahasiswa tidak ditemukan. Jalankan seeder role terlebih dahulu.');
            }

            $user = User::create($validated);
            $user->assignRole($mahasiswaRole);

            return $user;
        });

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function loginStore(LoginUserRequest $request): RedirectResponse
    {
        $request->authentication();

        // Rotasi ID sesi setelah autentikasi mencegah penggunaan ulang sesi sebelum login.
        $request->session()->regenerate();

        $user = Auth::user();
        abort_unless($user instanceof User, 403, 'Pengguna yang login tidak valid.');

        return redirect()->route($user->getDashboardRouteName())->with('success', 'login berhasil');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // Hapus sesi lama dan token CSRF agar data autentikasi tidak tertinggal.
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'berhasil logout.');

    }
}
