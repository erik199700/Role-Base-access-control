# RBAC 

Aplikasi Laravel untuk autentikasi dan pengelolaan pengguna, role, serta permission. Dashboard saat ini masih berupa halaman ringkasan.

## Fitur

- Login, logout, dan registrasi publik.
- Pengguna baru dari registrasi otomatis mendapat role `mahasiswa`. Verifikasi email belum diwajibkan.
- Pengelolaan pengguna, role, dan permission oleh admin.
- Pengguna non-admin hanya dapat melihat akun, role, dan permission yang berkaitan dengan dirinya. Pengelolaan role dan permission hanya tersedia bagi admin.
- Pencarian langsung pada tabel pengguna, role, dan permission, dengan filter server-side dan pagination.
- Pesan validasi form menggunakan Bahasa Indonesia.

## Tampilan aplikasi

### Dashboard

![Dashboard aplikasi RBAC](docs/screenshots/dashboard.jpg)

### Pengaturan permission untuk role

![Pengaturan permission role admin](docs/screenshots/role-permissions.jpg)

### Pengaturan role untuk pengguna

![Pengaturan role pengguna](docs/screenshots/user-roles.jpg)

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau SQLite
- Laravel 13 (dipasang oleh Composer)

## Instalasi lokal di Windows

Jalankan perintah berikut dari PowerShell di folder proyek.

1. Pasang dependency:

   ```powershell
   composer install
   npm install
   ```

2. Buat file konfigurasi lokal dan application key:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Atur koneksi database di `.env`.

   Untuk MySQL, isi `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai database lokal Anda.

   Template memakai SQLite secara default. Jika menggunakannya, pastikan file database tersedia:

   ```powershell
   if (-not (Test-Path database\database.sqlite)) {
       New-Item -ItemType File -Path database\database.sqlite | Out-Null
   }
   ```

4. Isi `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env`. Password admin harus 12–64 karakter. Seeder akan membuat atau memperbarui akun tersebut; menjalankan seeder lagi dapat memperbarui password mengikuti nilai `ADMIN_PASSWORD`.

5. Jalankan migration dan seeder pada database aplikasi yang benar:

   ```powershell
   php artisan migrate --seed
   ```

   Seeder membuat role `admin`, `dosen`, `mahasiswa`, permission bawaan, dan akun admin dari konfigurasi di atas.

6. Jalankan aplikasi dan Vite dalam terminal terpisah:

   ```powershell
   php artisan serve
   ```

   ```powershell
   npm run dev
   ```

   Untuk build asset produksi, gunakan `npm run build`.

## Aturan RBAC

- Role dengan slug `admin` adalah akses tertinggi. Slug tetap stabil saat nama role diubah dan role admin tidak dapat dihapus.
- Admin melewati pemeriksaan permission untuk akses panel.
- `CheckPermissionMiddleware` memeriksa slug permission sebelum meneruskan request. Pada route resource yang memakai `permission` tanpa argumen, middleware mengambil resource dan action dari dua bagian terakhir nama route, lalu membentuk slug seperti `view-user` untuk `user.index` atau `delete-role` untuk `role.destroy`.
- Pemetaan action resource adalah `index`/`show` → `view`, `create`/`store` → `create`, `edit`/`update` → `edit`, dan `destroy` → `delete`. Action yang tidak dikenal atau route tanpa nama ditolak untuk pengguna non-admin.
- Untuk route non-resource atau permission khusus, tentukan slug secara eksplisit, misalnya `permission:view-dashboard`, `permission:seting-profiles`, atau `permission:role-edit-permission`. Nama slug harus cocok dengan permission di database.
- Permission `seting-profiles` mengizinkan pengguna membuka pengaturan profil, sedangkan `update-profiles` mengizinkan perubahan. Keduanya hanya berlaku untuk data akun sendiri; URL pengaturan tidak menerima ID pengguna lain.
- Akun yang memiliki role admin tidak dapat diedit atau dihapus lewat panel, termasuk oleh admin lain.
- Role admin tidak dapat diberikan kepada pengguna lain melalui panel. Admin juga tidak dapat mengubah role miliknya sendiri atau role akun admin lain.
- Penghapusan role non-admin menghapus relasi role tersebut dari pengguna dan permission. Penghapusan permission menghapus relasinya dari role; akun dan role terkait tetap ada.
- Semua permission, termasuk permission yang dibuat seeder, dapat dihapus. Berhati-hatilah karena penghapusan permission dapat mencabut akses dari role yang menggunakannya.
- Slug role dan permission tidak berubah saat nama tampilannya diperbarui.
- Pencarian pengguna memeriksa awalan nama/email; pencarian role memeriksa awalan nama/slug; pencarian permission memeriksa awalan nama/modul/slug.
- Registrasi dibatasi enam permintaan per menit per alamat IP. Login membatasi lima percobaan per email dan alamat IP dalam periode satu menit.

## Menjalankan test

Sebelum menjalankan test, pastikan MySQL memiliki database khusus `absensi_rbac_testing` dan pengaturan koneksi test di `phpunit.xml` menunjuk ke database tersebut, bukan database aplikasi.

```powershell
php artisan test
```

Test menggunakan `RefreshDatabase` dan akan menghapus serta membuat ulang tabel pada database yang dikonfigurasi untuk PHPUnit. Jangan arahkan PHPUnit ke database berisi data aplikasi.

## Konfigurasi dan keamanan

- Jangan commit file konfigurasi lokal atau kredensial. `.env` dan variasi seperti `.env.local` serta `.env.testing` dikecualikan melalui `.gitignore`; hanya `.env.example` yang boleh masuk repository. Jangan masukkan `APP_KEY`, password admin, atau kredensial database ke file yang dilacak Git.
- Sebelum push pertama, periksa file yang akan di-commit dan pastikan `.env` terabaikan:

  ```powershell
  git status --short
  git check-ignore -v .env
  ```

- Database SQLite lokal, dependency `vendor` dan `node_modules`, serta hasil build Vite juga dikecualikan melalui aturan `.gitignore`.
- Untuk deployment, gunakan `APP_ENV=production`, `APP_DEBUG=false`, application key yang valid, serta kredensial database yang aman.
