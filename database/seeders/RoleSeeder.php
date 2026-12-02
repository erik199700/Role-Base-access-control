<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'nama' => 'admin',
                'slug' => 'admin',
            ],
            [
                'nama' => 'dosen',
                'slug' => 'dosen',
            ],
            [
                'nama' => 'mahasiswa',
                'slug' => 'mahasiswa',
            ],
        ];

        foreach ($roles as $role) {
            // Seeder dapat dijalankan berulang tanpa membuat role duplikat.
            Role::firstOrCreate(
                ['slug' => $role['slug']],
                ['nama' => $role['nama']],
            );
        }
    }
}
