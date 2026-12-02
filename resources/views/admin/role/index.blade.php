@extends('layouts.app')

@section('title', 'Daftar Role')

@section('content')
<div class="admin-page">

  <!-- PAGE HEADING -->
  <div class="page-heading">
    <h2>Data Role</h2>
  </div>

  <!-- TOOLBAR -->
  <div class="admin-toolbar">

    <x-admin.table-search
      :action="route('admin.role.index')"
      :search="$search"
      input-id="roleSearch"
      label="Cari role"
      placeholder="Nama role atau slug..." />
    @if ($isAdmin && $userPermissions->contains('create-role'))
    <a href="{{ route('admin.role.create') }}" class="admin-create-btn text-decoration-none">
      Tambah Role
    </a>
    @endif

  </div>

  <!-- TABLE CARD -->
  @php
    // Kolom jumlah user dan aksi pengelolaan hanya relevan bagi admin.
    $tableColumns = ['nama' => 'Nama Role', 'slug' => 'Slug'];
    if ($isAdmin) {
      $tableColumns['users_count'] = 'Jumlah User';
    }
    $tableColumns['permissions_count'] = 'Jumlah Permission';
    $showActions = $isAdmin && $userPermissions->intersect([
      'role-edit-permission',
      'edit-role',
      'delete-role',
    ])->isNotEmpty();
  @endphp
  <div class="admin-table-card" id="table-search-results" data-live-search-results data-admin-data-table="roles">

    <div class="admin-table-header">
      <h5>Daftar Role</h5>
      <div class="admin-table-header-actions">
        <span data-live-search-count>{{ $roles->total() }} Role</span>
        <x-admin.table-view-options
          :columns="$tableColumns"
          :mobile-hidden="$isAdmin ? ['slug', 'users_count'] : ['slug']" />
      </div>
    </div>

    <div class="admin-table-wrapper">

      <table class="admin-table">
        <caption class="visually-hidden">Daftar role</caption>

        <thead>
          <tr>
            <th scope="col" class="admin-table-index">No</th>
            <x-admin.table-sort-header label="Nama Role" field="nama" :sort="$sort" :direction="$direction" />
            <x-admin.table-sort-header label="Slug" field="slug" :sort="$sort" :direction="$direction" :mobile-hidden="true" />
            @if ($isAdmin)
              <th scope="col" data-column-key="users_count" data-mobile-hidden="true">Jumlah User</th>
            @endif
            <th scope="col" data-column-key="permissions_count">Jumlah Permission</th>
            @if ($showActions)
              <th scope="col" class="admin-table-actions-cell">Aksi</th>
            @endif
          </tr>
        </thead>


        <tbody>
          @forelse ($roles as $role)
          @php
            // Role admin tetap tidak dapat dihapus meskipun aksi delete tersedia bagi admin.
            $canManagePermissions = $userPermissions->contains('role-edit-permission');
            $canEditRole = $userPermissions->contains('edit-role');
            $canDeleteRole = $userPermissions->contains('delete-role') && $role->slug !== 'admin';
          @endphp
          <tr>
            <td class="admin-table-index">{{ $roles->firstItem() + $loop->index }}</td>
            <td data-column-key="nama">{{ $role->nama }}</td>
            <td data-column-key="slug" data-mobile-hidden="true">{{ $role->slug }}</td>
            @if ($isAdmin)
              <td data-column-key="users_count" data-mobile-hidden="true">{{ $role->users_count }}</td>
            @endif
            <td data-column-key="permissions_count">{{ $role->permissions_count }}</td>

            @if ($showActions)
            <td class="text-center admin-table-actions-cell">
              @if ($canManagePermissions || $canEditRole || $canDeleteRole)
                <x-admin.table-actions :label="'Aksi role ' . $role->nama">
                @if ($canManagePermissions)
                  <x-admin.table-action
                    variant="manage"
                    icon="bi-shield-lock"
                    :label="'Atur permission role ' . $role->nama"
                    text="Atur permission"
                    :href="route('admin.role.permissions.edit', $role->slug)" />
                @endif

                @if ($canEditRole)
                  <x-admin.table-action
                    variant="edit"
                    icon="bi-pencil-square"
                    :label="'Edit role ' . $role->nama"
                    text="Edit"
                    :href="route('admin.role.edit', $role->slug)" />
                @endif

                @if ($canDeleteRole)
                  <x-admin.table-action
                    variant="delete"
                    icon="bi-trash3"
                    :label="'Hapus role ' . $role->nama"
                    text="Hapus"
                    :form-action="route('admin.role.destroy', $role->slug)"
                    confirm="Role ini akan dilepaskan dari semua user dan permission terkait."
                    :confirm-name="$role->nama"
                    confirm-entity="role" />
                @endif
                </x-admin.table-actions>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>
            @endif


          </tr>
          @empty
            <tr>
              <td colspan="{{ $showActions ? 6 : ($isAdmin ? 5 : 4) }}" class="text-center text-muted py-4">
                {{ $search !== '' ? 'Tidak ada role yang cocok dengan pencarian.' : 'Belum ada data role.' }}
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
          Menampilkan {{ $roles->firstItem() ?? 0 }}–{{ $roles->lastItem() ?? 0 }} dari {{ $roles->total() }} role
        </div>
        <x-admin.table-page-size
          :per-page="$roles->perPage()"
          :search="$search"
          :sort="$sort"
          :direction="$direction"
          table-key="roles" />
      </div>

      <div class="admin-pagination-buttons">
        {{ $roles->onEachSide(1)->links('pagination::bootstrap-5') }}
      </div>

    </div>

  </div>

</div>
@endsection