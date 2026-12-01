<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = trim((string) config('admin.name'));
        $email = Str::lower(trim((string) config('admin.email')));
        $password = (string) config('admin.password');

        if (
            $name === ''
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || mb_strlen($password) < 12
            || mb_strlen($password) > 64
        ) {
            throw new RuntimeException(
                'ADMIN_NAME dan ADMIN_EMAIL harus valid, dan ADMIN_PASSWORD harus berisi 12-64 karakter.'
            );
        }

        $roleAdmin = Role::where('slug', 'admin')->firstOrFail();

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ]
        );

        $admin->roles()->syncWithoutDetaching($roleAdmin->id);

    }
}
