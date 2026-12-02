# Role-Based Access Control

Aplikasi web berbasis Laravel untuk autentikasi dan pengelolaan pengguna, role, serta permission. Semua jenis pengguna memakai dashboard bersama; bagian yang dapat dilihat ditentukan oleh gabungan permission dari seluruh role yang dimiliki akun.

## Fitur

- Login dan logout dengan session regeneration, normalisasi email, validasi berbahasa Indonesia, serta pembatasan percobaan login.
- Registrasi publik. User baru otomatis mendapat role `mahasiswa`; verifikasi email tidak diwajibkan.
- Dashboard bersama di `/dashboard`. Pengguna yang sudah login dan membuka halaman guest seperti `/` atau `/login` diarahkan kembali ke dashboard bersama.
- Pengelolaan user, role, permission, dan permission yang dimiliki role.
- Pengaturan profil sendiri. Permission `setting-profiles` melindungi form profil sekaligus penyimpanannya.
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
| Dashboard bersama | `/dashboard` | `dashboard` |
| Alias dashboard admin | `/admin/dashboard` | `admin.dashboard` |
| Alias dashboard dosen | `/dosen/dashboard` | `dosen.dashboard` |
| Alias dashboard mahasiswa | `/mahasiswa/dashboard` | `mahasiswa.dashboard` |
| Pengelolaan role | `/admin/role` | `admin.role.*` |
| Pengelolaan user | `/admin/user` | `admin.user.*` |
| Pengelolaan permission | `/admin/permission` | `admin.permission.*` |
| Pengaturan profil admin | `/admin/edit/profile` | `admin.edit.profile` |
| Pengaturan profil dosen | `/dosen/edit/profile` | `dosen.edit.profile` |
| Pengaturan profil mahasiswa | `/mahasiswa/edit/profile` | `mahasiswa.edit.profile` |

Route aplikasi selain halaman guest dilindungi middleware `auth`. Route dashboard bersama memakai middleware bawaan `can:view-dashboard`; alias dashboard lama memeriksa permission dashboard masing-masing lalu mengalihkan ke `/dashboard`. Prefix URL seperti `/admin` mengelompokkan route, tetapi bukan pembatas role dengan sendirinya. Akses ke resource diperiksa oleh policy melalui `Gate::authorize` di controller atau `authorize()` pada FormRequest; middleware permission custom tidak digunakan.

## Role dan permission

Relasi RBAC disimpan pada tabel `user_roles` dan `role_permissions`. Satu user dapat memiliki beberapa role, dan satu role dapat memiliki beberapa permission.

Dashboard memakai satu route bersama (`/dashboard`). Login dan redirect pengguna terautentikasi tidak memilih dashboard berdasarkan role pertama atau urutan prioritas. User yang memiliki beberapa role mendapatkan gabungan permission dari seluruh role tersebut; bagian dashboard yang ditampilkan mengikuti permission dashboard yang dimiliki:

- `view-admin-dashboard`
- `view-dosen-dashboard`
- `view-mahasiswa-dashboard`

Seeder memberikan permission dashboard yang sesuai kepada setiap role. `setting-profiles` juga digunakan untuk menyimpan perubahan profil. `user-edit-role` dan `role-edit-permission` masing-masing mengizinkan membuka form serta menyimpan perubahan role user dan permission role.

Operasi pada model `User`, `Role`, dan `Permission` diotorisasi oleh policy masing-masing. Controller memakai `Gate::authorize`, sedangkan FormRequest memeriksa otorisasi sebelum validasi input. Laravel menghubungkan model ke policy melalui atribut `UsePolicy`. Akses dashboard memakai Gate karena dashboard bukan resource model; route alias dashboard memakai middleware bawaan `can`.

### Pembagian permission bawaan

`RolePermissionSeeder` menyinkronkan permission role bawaan:

- `admin` mendapat permission pengelolaan user, role, dan permission, termasuk `user-edit-role`, `role-edit-permission`, `setting-profiles`, dan `view-admin-dashboard`.
- `dosen` hanya mendapat `setting-profiles` dan `view-dosen-dashboard`.
- `mahasiswa` hanya mendapat `setting-profiles` dan `view-mahasiswa-dashboard`.

Tidak ada bypass permission untuk role `admin`: Gate dashboard dan policy resource tetap memeriksa permission eksplisit. Pembuatan/penghapusan user serta pengelolaan role dan permission mensyaratkan role `admin` sekaligus permission tindakan terkait. Perubahan data user juga memerlukan `edit-user`; pengguna non-admin yang diberi permission tersebut hanya dapat mengubah akunnya sendiri. Hak melihat daftar diperiksa dengan permission `view-*`; policy/controller juga membatasi data yang terlihat bagi akun non-admin jika permission tersebut diberikan. Karena satu user dapat memiliki beberapa role, user dengan role dosen dan mahasiswa akan memiliki akses ke kedua bagian dashboard, tetapi tidak otomatis mendapat akses pengelolaan inti.

Dashboard bersama menampilkan ringkasan admin hanya jika user memiliki `view-admin-dashboard`; bagian dosen dan mahasiswa ditampilkan sesuai permission masing-masing. URL dashboard lama (`/admin/dashboard`, `/dosen/dashboard`, dan `/mahasiswa/dashboard`) tetap mengalihkan ke dashboard bersama setelah permission masing-masing diperiksa.

Aturan akses tambahan:

- Pengguna non-admin hanya dapat mengakses data sesuai cakupan policy/controller; daftar user dibatasi pada akun sendiri, sedangkan role dan permission dibatasi pada yang terkait dengan role pengguna.
- Pengaturan profil hanya berlaku untuk akun sendiri. `setting-profiles` memberi akses ke form dan penyimpanan; mengganti kata sandi juga meminta kata sandi saat ini.
- Operasi pembuatan, perubahan, dan penghapusan role/permission mensyaratkan role `admin` serta permission tindakan terkait.
- Akun admin tidak dapat diedit atau dihapus lewat pengelolaan user; role admin tidak dapat diberikan kepada user lain lewat form pengelolaan role.
- Slug role dan permission menjadi identifier pada URL. Slug role tidak diedit setelah dibuat; slug permission dibentuk dari nama saat permission diedit.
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


