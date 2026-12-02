@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
<div class="admin-page">

  <!-- PAGE HEADING -->
  <div class="page-heading">
    <h2>Data User</h2>
  </div>

  <!-- TOOLBAR -->
  <div class="admin-toolbar">

    <x-admin.table-search
      :action="route('admin.user.index')"
      :search="$search"
      input-id="userSearch"
      label="Cari user"
      placeholder="Nama atau email..." />
    @if ($isAdmin && $userPermissions->contains('create-user'))
    <a href="{{ route('admin.user.create') }}" class="admin-create-btn text-decoration-none">
      Tambah User
    </a>
    @endif

  </div>

  <!-- TABLE CARD -->
  <div class="admin-table-card" id="table-search-results" data-live-search-results data-admin-data-table="users">

    <div class="admin-table-header">
      <h5>Daftar User</h5>
      <div class="admin-table-header-actions">
        <span data-live-search-count>{{ $users->total() }} User</span>
        <x-admin.table-view-options :columns="[
          'name' => 'Nama User',
          'email' => 'Email',
          'roles' => 'Role',
          'created_at' => 'Dibuat pada',
        ]" :mobile-hidden="['created_at']" />
      </div>
    </div>

    <div class="admin-table-wrapper">

      <table class="admin-table">
        <caption class="visually-hidden">Daftar user</caption>

        <thead>
          <tr>
            <th scope="col" class="admin-table-index">No</th>
            <x-admin.table-sort-header label="Nama User" field="name" :sort="$sort" :direction="$direction" />
            <x-admin.table-sort-header label="Email" field="email" :sort="$sort" :direction="$direction" />
            <th scope="col" data-column-key="roles">Role</th>
            <x-admin.table-sort-header label="Dibuat Pada" field="created_at" :sort="$sort" :direction="$direction" :mobile-hidden="true" />
            <th scope="col" class="admin-table-actions-cell">Aksi</th>
          </tr>
        </thead>


        <tbody>
          @forelse ($users as $user)
          @php
            // Sembunyikan aksi untuk akun admin dan larang pengelolaan akun sendiri dari UI.
            $isAdminRole = $user->roles->contains('slug', 'admin');
            $isCurrentUser = auth()->user()->is($user);
            $canManageRoles = $isAdmin
                && $userPermissions->contains('user-edit-role')
                && !$isCurrentUser
                && !$isAdminRole;
            $canEditUser = $userPermissions->contains('edit-user') && !$isAdminRole;
            $canDeleteUser = $isAdmin
                && $userPermissions->contains('delete-user')
                && !$isAdminRole
                && !$isCurrentUser;
          @endphp
          <tr>
            <td class="admin-table-index">{{ $users->firstItem() + $loop->index }}</td>
            <td data-column-key="name">{{ $user->name }}</td>
            <td data-column-key="email">{{ $user->email }}</td>
            <td data-column-key="roles">
                @forelse ($user->roles as $role)
                    <span class="badge bg-primary">{{ $role->nama }}</span>
                @empty
                    <span class="text-muted">-</span>
                @endforelse
            </td>
            <td data-column-key="created_at" data-mobile-hidden="true">{{ $user->created_at->format('d/m/Y H:i') }}</td>

            <td class="text-center admin-table-actions-cell">
              @if ($canManageRoles || $canEditUser || $canDeleteUser)
                <x-admin.table-actions :label="'Aksi user ' . $user->name">
                @if ($canManageRoles)
                  <x-admin.table-action
                    variant="manage"
                    icon="bi-person-gear"
                    :label="'Atur role user ' . $user->name"
                    text="Atur role"
                    :href="route('admin.user.roles.edit', $user)" />
                @endif

                @if ($canEditUser)
                  <x-admin.table-action
                    variant="edit"
                    icon="bi-pencil-square"
                    :label="'Edit user ' . $user->name"
                    text="Edit"
                    :href="route('admin.user.edit', $user)" />
                @endif
                @if ($canDeleteUser)
                  <x-admin.table-action
                    variant="delete"
                    icon="bi-trash3"
                    :label="'Hapus user ' . $user->name"
                    text="Hapus"
                    :form-action="route('admin.user.destroy', $user)"
                    confirm="Tindakan ini tidak dapat dibatalkan."
                    :confirm-name="$user->name"
                    confirm-entity="user" />
                @endif
                </x-admin.table-actions>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>


          </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">
                {{ $search !== '' ? 'Tidak ada user yang cocok dengan pencarian.' : 'Belum ada data user.' }}
              </td>
            </tr>
          @endforelse
        </tbody>

      </table>

    </div>

    <!-- PAGINATION -->
    <div class="admin-pagination">
      <div class="admin-pagination-meta">
        <div class="admin-pagination-info">
          Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} user
        </div>
        <x-admin.table-page-size
          :per-page="$users->perPage()"
          :search="$search"
          :sort="$sort"
          :direction="$direction"
          table-key="users" />
      </div>

      <div class="admin-pagination-buttons">
        {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
      </div>

    </div>

  </div>

</div>
@endsection