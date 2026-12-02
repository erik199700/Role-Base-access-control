<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Seting\ProfileUpdateRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserSetingController extends Controller
{
    public function edit(Request $request): View
    {
        Gate::authorize('editProfile', $request->user());
        // Awalan route menjaga tautan kembali tetap sesuai dashboard pengguna yang sedang aktif.
        $routePrefix = explode('.', (string) $request->route()?->getName(), 2)[0];

        return view('admin.seting.profile', compact('routePrefix'));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        // current_password hanya untuk validasi dan tidak boleh disimpan sebagai atribut user.
        unset($validated['current_password']);
        $routePrefix = explode('.', (string) $request->route()?->getName(), 2)[0];
        $editProfileRoute = $routePrefix.'.edit.profile';

        if (! $request->filled('password')) {
            // Kata sandi opsional: nilai kosong tidak boleh menimpa hash yang tersimpan.
            unset($validated['password']);
        }

        $user = $request->user();
        $user->fill($validated);

        // Hindari query UPDATE ketika semua nilai yang dikirim sama dengan data tersimpan.
        if (! $user->isDirty()) {
            return redirect()
                ->route($editProfileRoute)
                ->with('warning', 'Tidak ada perubahan data profil untuk disimpan.');
        }

        $user->save();

        return redirect()
            ->route($editProfileRoute)
            ->with('success', 'Pengaturan profil berhasil diperbarui.');
    }
}
