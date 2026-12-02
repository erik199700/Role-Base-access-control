<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_their_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.test',
            'password' => 'OldPassword123!',
        ]);
        $this->grantProfilePermission($user, 'setting-profiles');
        $this->grantProfilePermission($user, 'update-profiles');

        $this->actingAs($user)
            ->patch(route('mahasiswa.update.profile'), [
                'name' => 'Nama Baru',
                'email' => 'BARU@example.test',
                'current_password' => '',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('mahasiswa.edit.profile'))
            ->assertSessionHas('success', 'Pengaturan profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.test', $user->email);
        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
    }

    public function test_user_must_provide_the_current_password_to_change_it(): void
    {
        $user = User::factory()->create([
            'password' => 'OldPassword123!',
        ]);
        $this->grantProfilePermission($user, 'update-profiles');

        $this->actingAs($user)
            ->patch(route('mahasiswa.update.profile'), [
                'name' => $user->name,
                'email' => $user->email,
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
                'current_password' => 'WrongPassword123!',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('OldPassword123!', $user->fresh()->password));
    }

    public function test_unchanged_profile_does_not_report_a_successful_update(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Tetap',
            'email' => 'tetap@example.test',
        ]);
        $this->grantProfilePermission($user, 'update-profiles');
        $updatedAt = $user->updated_at->toISOString();

        $this->actingAs($user)
            ->patch(route('mahasiswa.update.profile'), [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => '',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('mahasiswa.edit.profile'))
            ->assertSessionHas('warning', 'Tidak ada perubahan data profil untuk disimpan.')
            ->assertSessionMissing('success');

        $this->assertSame($updatedAt, $user->fresh()->updated_at->toISOString());
    }

    public function test_empty_profile_submission_is_rejected_by_validation(): void
    {
        $user = User::factory()->create();
        $this->grantProfilePermission($user, 'update-profiles');

        $this->actingAs($user)
            ->patch(route('mahasiswa.update.profile'), [])
            ->assertSessionHasErrors(['name', 'email'])
            ->assertSessionMissing('success');
    }

    public function test_guest_cannot_open_profile_settings(): void
    {
        $this->get(route('mahasiswa.edit.profile'))
            ->assertRedirect(route('login'));
    }

    public function test_profile_settings_requires_its_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('mahasiswa.edit.profile'))
            ->assertForbidden();

        $this->grantProfilePermission($user, 'setting-profiles');

        $this->get(route('mahasiswa.edit.profile'))->assertOk();
    }

    public function test_dosen_with_profile_permissions_can_view_and_update_their_profile(): void
    {
        $user = User::factory()->create();
        $this->grantProfilePermission($user, 'setting-profiles', 'dosen');
        $this->grantProfilePermission($user, 'update-profiles', 'dosen');

        $this->actingAs($user)
            ->get(route('dosen.edit.profile'))
            ->assertOk();

        $this->patch(route('dosen.update.profile'), [
            'name' => 'Nama Dosen Baru',
            'email' => $user->email,
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ])
            ->assertRedirect(route('dosen.edit.profile'))
            ->assertSessionHas('success', 'Pengaturan profil berhasil diperbarui.');
    }

    public function test_profile_update_requires_its_permission(): void
    {
        $user = User::factory()->create(['name' => 'Nama Lama']);
        $this->grantProfilePermission($user, 'setting-profiles');

        $this->actingAs($user)
            ->patch(route('mahasiswa.update.profile'), [
                'name' => 'Nama Baru',
                'email' => $user->email,
            ])
            ->assertForbidden();

        $this->assertSame('Nama Lama', $user->fresh()->name);
    }

    public function test_user_cannot_access_another_users_profile_by_url(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create(['name' => 'Nama Rahasia']);
        $this->grantProfilePermission($user, 'setting-profiles');
        $this->grantProfilePermission($user, 'update-profiles');

        $this->actingAs($user)
            ->get('/user/'.$otherUser->id.'/settings')
            ->assertNotFound();

        $this->patch('/user/'.$otherUser->id.'/settings', [
            'name' => 'Diubah',
            'email' => $otherUser->email,
        ])->assertNotFound();

        $this->assertSame('Nama Rahasia', $otherUser->fresh()->name);
    }

    private function grantProfilePermission(User $user, string $slug, string $roleSlug = 'mahasiswa'): void
    {
        $permission = Permission::firstOrCreate(
            ['slug' => $slug],
            ['nama' => $slug, 'modul' => 'user'],
        );
        $role = Role::firstOrCreate(
            ['slug' => $roleSlug],
            ['nama' => ucfirst($roleSlug)],
        );

        $role->givePermissionTo($permission);
        $user->assignRole($role);
    }
}
