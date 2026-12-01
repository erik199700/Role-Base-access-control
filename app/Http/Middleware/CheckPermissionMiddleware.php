<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissionMiddleware
{
    /**
     * Menentukan apakah pengguna boleh mengakses Route.
     *
     * $request    : Informasi permintaan HTTP.
     * $next       : Fungsi untuk meneruskan permintaan.
     * $permission : Permission opsional yang ditentukan langsung di Route.
     */
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        // Mengambil pengguna yang sedang login.
        $user = $request->user();

        // Jika tidak ada pengguna yang login, tolak akses.
        // Route juga tetap harus dilindungi Middleware auth.
        if (! $user) {
            abort(403, 'Anda harus login untuk mengakses halaman ini.');
        }

        // Muat role sekali agar pemeriksaan berikutnya memakai relasi yang sama.
        $user->loadMissing('roles');

        if ($user->hasRole('admin')) {
            return $next($request);
        }

        /*
         * Jika Permission tidak diberikan secara langsung
         * melalui Route, tentukan Permission secara otomatis
         * berdasarkan nama Route.
         */
        if ($permission === null) {

            // Mengambil nama Route yang sedang diakses.
            // Contoh: admin.role.index
            $routeName = $request->route()?->getName();

            // Pastikan Route memiliki nama.
            if (! $routeName) {
                abort(403, 'Route belum memiliki nama.');
            }

            // Memisahkan nama Route berdasarkan tanda titik.
            // Contoh: admin.role.index menjadi:
            // ['admin', 'role', 'index']
            $segments = explode('.', $routeName);

            // Nama Route minimal harus memiliki dua bagian:
            // resource dan action.
            if (count($segments) < 2) {
                abort(403, 'Format nama Route tidak valid.');
            }

            // Mengambil bagian terakhir sebagai action.
            // Contoh: index
            $action = array_pop($segments);

            // Mengambil bagian sebelum action sebagai resource.
            // Contoh: role
            $resource = array_pop($segments);

            // Mengubah action Route menjadi jenis Permission.
            $actionPermission = [
                'index' => 'view',
                'show' => 'view',
                'create' => 'create',
                'store' => 'create',
                'edit' => 'edit',
                'update' => 'edit',
                'destroy' => 'delete',
            ];

            // Mengambil prefix Permission berdasarkan action.
            // Jika action tidak terdaftar, hasilnya null.
            $prefix = $actionPermission[$action] ?? null;

            // Tolak akses jika action tidak dikenal
            // atau nama resource tidak tersedia.
            if (! $prefix || ! $resource) {
                abort(403, 'Permission untuk Route ini belum ditentukan.');
            }

            // Membentuk slug Permission secara otomatis.
            // Contoh: view + role menjadi view-role.
            $permission = $prefix.'-'.Str::kebab($resource);
        }

        // Memeriksa apakah pengguna memiliki Permission tersebut.
        // Jika tidak memiliki, akses ditolak.
        if (! $user->hasPermissionTo($permission)) {
            abort(403, 'Anda tidak memiliki izin mengakses halaman ini!');
        }

        // Jika pemeriksaan berhasil, lanjutkan ke proses berikutnya.
        return $next($request);
    }
}
