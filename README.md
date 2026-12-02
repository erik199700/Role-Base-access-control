# Role-Based Access Control

Aplikasi web berbasis Laravel untuk autentikasi dan pengelolaan pengguna, role, serta permission. Dashboard saat ini menampilkan ringkasan jumlah user, role, dan permission; ketiga route dashboard masih menggunakan tampilan ringkasan yang sama.

## Fitur

- Login dan logout dengan session regeneration, normalisasi email, validasi berbahasa Indonesia, serta pembatasan percobaan login.
- Registrasi publik. User baru otomatis mendapat role `mahasiswa`; verifikasi email tidak diwajibkan.
- Pengalihan dashboard berdasarkan role: `admin`, `dosen`, atau `mahasiswa`, dengan prioritas tersebut jika user mempunyai lebih dari satu role. Role lain menggunakan route fallback `admin.dashboard`. Pengguna yang sudah login dan membuka `/` atau `/login` diarahkan ke dashboard sesuai role.
- Pengelolaan user, role, permission, dan permission yang dimiliki role.
- Pengaturan profil sendiri dengan permission terpisah untuk melihat dan memperbarui profil.
- Pencarian server-side dan pagination untuk daftar user, role, dan permission.

## Teknologi dan persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau SQLite
- Laravel 13

Frontend menggunakan Vite, Tailwind CSS, Bootstrap, dan Bootstrap Icons.

## Route utama

| Fitur | URL | Nama route |
|---|---|---|
| Form registrasi | `/` | — |
| Registrasi | `/register` | `registrasi` (GET), `registrasi.store` (POST) |
| Login | `/login` | `login`, `login.store` |
| Dashboard admin | `/admin/dashboard` | `admin.dashboard` |
| Dashboard dosen | `/dosen/dashboard` | `dosen.dashboard` |
| Dashboard mahasiswa | `/mahasiswa/dashboard` | `mahasiswa.dashboard` |
| Pengelolaan role | `/admin/role` | `admin.role.*` |
| Pengelolaan user | `/admin/user` | `admin.user.*` |
| Pengelolaan permission | `/admin/permission` | `admin.permission.*` |
| Pengaturan profil admin | `/admin/edit/profile` | `admin.edit.profile` |
| Pengaturan profil dosen | `/dosen/edit/profile` | `dosen.edit.profile` |
| Pengaturan profil mahasiswa | `/mahasiswa/edit/profile` | `mahasiswa.edit.profile` |

Route aplikasi selain halaman guest dilindungi middleware `auth`. Prefix URL seperti `/admin` mengelompokkan route, tetapi bukan pembatas role dengan sendirinya; akses ditentukan middleware permission dan policy yang digunakan.

## Role dan permission

Relasi RBAC disimpan pada tabel `user_roles` dan `role_permissions`. Satu user dapat memiliki beberapa role, dan satu role dapat memiliki beberapa permission.

Dashboard memakai satu route bersama (`/dashboard`). User yang memiliki beberapa role mendapatkan gabungan permission dari seluruh role tersebut; bagian dashboard yang ditampilkan mengikuti permission dashboard yang dimiliki:

- `view-admin-dashboard`
- `view-dosen-dashboard`
- `view-mahasiswa-dashboard`

Seeder memberikan permission dashboard yang sesuai kepada setiap role. `setting-profiles` juga digunakan untuk menyimpan perubahan profil. `user-edit-role` dan `role-edit-permission` masing-masing mengizinkan membuka form serta menyimpan perubahan role user dan permission role.

Route resource menggunakan middleware `permission` untuk memetakan action dan nama resource ke permission. Contohnya, `admin.role.index` membutuhkan `view-role` dan `admin.user.destroy` membutuhkan `delete-user`. Route non-resource menggunakan permission eksplisit. Pada dashboard bersama, pemisah `|` berarti pengguna cukup memiliki salah satu permission yang disebutkan. Route dashboard lama (`/admin/dashboard`, `/dosen/dashboard`, dan `/mahasiswa/dashboard`) mengalihkan pengguna ke `/dashboard` setelah memeriksa permission masing-masing.

### Pembagian permission bawaan

`RolePermissionSeeder` menyinkronkan permission role bawaan:

- `admin` mendapat permission pengelolaan user, role, dan permission, termasuk `user-edit-role`, `role-edit-permission`, `setting-profiles`, dan `view-admin-dashboard`.
- `dosen` hanya mendapat `setting-profiles` dan `view-dosen-dashboard`.
- `mahasiswa` hanya mendapat `setting-profiles` dan `view-mahasiswa-dashboard`.

Tidak ada bypass permission untuk role `admin`: middleware dan policy tetap memeriksa permission eksplisit. Pengelolaan user, role, dan permission mensyaratkan role `admin` sekaligus permission untuk tindakan terkait. Karena satu user dapat memiliki beberapa role, user dengan role dosen dan mahasiswa akan memiliki akses ke kedua bagian dashboard, tetapi tidak otomatis mendapat akses pengelolaan inti.

Dashboard bersama menampilkan ringkasan admin hanya jika user memiliki `view-admin-dashboard`; bagian dosen dan mahasiswa ditampilkan sesuai permission masing-masing. URL dashboard lama (`/admin/dashboard`, `/dosen/dashboard`, dan `/mahasiswa/dashboard`) tetap mengalihkan ke dashboard bersama setelah permission masing-masing diperiksa.

Aturan akses tambahan:

- Pengguna non-admin hanya dapat mengakses data user, role, dan permission sesuai cakupan pada policy/controller; misalnya daftar user dibatasi pada akun sendiri.
- Pengaturan profil berlaku untuk akun sendiri. `setting-profiles` memberi akses melihat form dan menyimpan perubahan.
- Pengelolaan role dan permission dibatasi kepada admin oleh policy.
- Akun admin tidak dapat dihapus atau diedit melalui pengelolaan user; role admin tidak dapat diberikan kepada user lain melalui form pengelolaan role.
- Slug role dan permission adalah identifier akses. Mengubah nama tampilan tidak mengubah slug.
- Menghapus role atau permission menghapus relasi terkait melalui foreign key cascade. Menghapus permission dapat mencabut akses dari role yang menggunakannya.
- Registrasi dibatasi enam request per menit per IP. Login membatasi lima percobaan per email dan IP dalam periode satu menit.

## Seeder dan data awal

`DatabaseSeeder` menjalankan seeder dalam urutan berikut:

1. `RoleSeeder` membuat role `admin`, `dosen`, dan `mahasiswa`.
2. `PermissionSeeder` membuat permission bawaan.
3. `RolePermissionSeeder` menyinkronkan permission bawaan admin, dosen, dan mahasiswa sesuai daftar di atas.
4. `UserSeeder` membuat atau memperbarui user admin dari variabel konfigurasi.

Konfigurasikan `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder. Password admin harus 12–64 karakter. Menjalankan seeder lagi dapat memperbarui nama, email, dan password akun admin berdasarkan nilai konfigurasi saat itu. Untuk menerapkan ulang pembagian permission pada database yang sudah ada, jalankan `php artisan db:seed --class=RolePermissionSeeder`. Seeder ini mengganti seluruh assignment permission pada role bawaan tersebut; assignment khusus yang pernah ditambahkan ke role admin/dosen/mahasiswa akan disinkronkan kembali sesuai aturan di atas.

## Instalasi lokal di Windows

Jalankan perintah dari PowerShell di folder proyek.

1. Pasang dependency:

   ```powershell
   composer install
   npm install
   ```

2. Buat konfigurasi lokal dan application key:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Atur koneksi database di `.env`. Template menggunakan SQLite. Pastikan file database tersedia:

   ```powershell
   if (-not (Test-Path database\database.sqlite)) {
       New-Item -ItemType File -Path database\database.sqlite | Out-Null
   }
   ```

   Untuk MySQL, isi `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai konfigurasi lokal.

4. Isi `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env`.

5. Jalankan migration dan seeder:

   ```powershell
   php artisan migrate --seed
   ```

6. Jalankan server Laravel dan Vite pada terminal terpisah:

   ```powershell
   php artisan serve
   ```

   ```powershell
   npm run dev
   ```

   Untuk membuat asset produksi:

   ```powershell
   npm run build
   ```

## Menjalankan test

`phpunit.xml` mengarahkan test ke database MySQL khusus `absensi_rbac_testing`. Pastikan database tersebut tersedia sebelum menjalankan:

```powershell
php artisan test
```

Test menggunakan `RefreshDatabase`, sehingga tabel pada database yang dikonfigurasi untuk PHPUnit dapat dibuat ulang. Jangan arahkan konfigurasi test ke database aplikasi yang berisi data penting.

## Screenshot

### Dashboard
Name	Last commit message	Last commit date
..

![Dashboard aplikasi RBAC](docs/screenshots/dashboard.jpg)

### Pengaturan permission untuk role

![Pengaturan permission role admin](docs/screenshots/PERMISSIONS.jpg)
![Pengaturan permission role admin](docs/screenshots/PERMISSION.jpg)

### Pengaturan role untuk pengguna
![Pengaturan role pengguna](docs/screenshots/USERS.jpg)

![Pengaturan role pengguna](docs/screenshots/EDIT ROLE.jpg)
