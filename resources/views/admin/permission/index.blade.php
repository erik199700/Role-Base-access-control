@extends('layouts.app')

@section('title', 'Daftar Permission')

@section('content')
<div class="admin-page">

  <!-- PAGE HEADING -->
  <div class="page-heading">
    <h2>Data Permission</h2>
  </div>

  <!-- TOOLBAR -->
  <div class="admin-toolbar">

    <x-admin.table-search
      :action="route('admin.permission.index')"
      :search="$search"
      input-id="permissionSearch"
      label="Cari permission"
      placeholder="Nama, modul, atau slug..." />
    @if ($isAdmin && $userPermissions->contains('create-permission'))
    <a href="{{ route('admin.permission.create') }}" class="admin-create-btn text-decoration-none">
      Tambah Permission
    </a>
    @endif

  </div>

  <!-- TABLE CARD -->
  @php
    // Statistik assignment dan aksi pengelolaan permission hanya ditampilkan kepada admin.
    $tableColumns = [
      'nama' => 'Nama',
      'modul' => 'Modul',
      'slug' => 'Slug',
      'created_at' => 'Dibuat pada',
    ];
    if ($isAdmin) {
      $tableColumns['roles_count'] = 'Jumlah Role';
    }
    $showActions = $isAdmin && $userPermissions->intersect([
      'edit-permission',
      'delete-permission',
    ])->isNotEmpty();
  @endphp
  <div class="admin-table-card" id="table-search-results" data-live-search-results data-admin-data-table="permissions">

    <div class="admin-table-header">
      <h5>Daftar Permission</h5>
      <div class="admin-table-header-actions">
        <span data-live-search-count>{{ $permissions->total() }} Permission</span>
        <x-admin.table-view-options
          :columns="$tableColumns"
          :mobile-hidden="$isAdmin ? ['created_at', 'roles_count'] : ['created_at']" />
      </div>
    </div>

    <div class="admin-table-wrapper">

      <table class="admin-table">
        <caption class="visually-hidden">Daftar permission</caption>

        <thead>
          <tr>
            <th scope="col" class="admin-table-index">No</th>
            <x-admin.table-sort-header label="Nama" field="nama" :sort="$sort" :direction="$direction" />
            <x-admin.table-sort-header label="Modul" field="modul" :sort="$sort" :direction="$direction" />
            <x-admin.table-sort-header label="Slug" field="slug" :sort="$sort" :direction="$direction" />
            <x-admin.table-sort-header label="Dibuat pada" field="created_at" :sort="$sort" :direction="$direction" :mobile-hidden="true" />
            @if ($isAdmin)
              <th scope="col" data-column-key="roles_count" data-mobile-hidden="true">Jumlah Role</th>
            @endif
            @if ($showActions)
              <th scope="col" class="admin-table-actions-cell">Aksi</th>
            @endif
          </tr>
        </thead>


        <tbody>
          @forelse ($permissions as $permission)
          @php
            $canEditPermission = $userPermissions->contains('edit-permission');
            $canDeletePermission = $userPermissions->contains('delete-permission');
          @endphp
          <tr>
            <td class="admin-table-index">{{ $permissions->firstItem() + $loop->index }}</td>
            <td data-column-key="nama">{{ $permission->nama }}</td>
            <td data-column-key="modul">{{ $permission->modul }}</td>
            <td data-column-key="slug">{{ $permission->slug }}</td>
            <td data-column-key="created_at" data-mobile-hidden="true">{{ $permission->created_at->format('d/m/Y H:i') }}</td>

            @if ($isAdmin)
            <td data-column-key="roles_count" data-mobile-hidden="true">{{ $permission->roles_count }}</td>
            @endif
            @if ($showActions)
            <td class="text-center admin-table-actions-cell">
              @if ($canEditPermission || $canDeletePermission)
                <x-admin.table-actions :label="'Aksi permission ' . $permission->nama">
                @if ($canEditPermission)
                  <x-admin.table-action
                    variant="edit"
                    icon="bi-pencil-square"
                    :label="'Edit permission ' . $permission->nama"
                    text="Edit"
                    :href="route('admin.permission.edit', $permission->slug)" />
                @endif

                @if ($canDeletePermission)
                  <x-admin.table-action
                    variant="delete"
                    icon="bi-trash3"
                    :label="'Hapus permission ' . $permission->nama"
                    text="Hapus"
                    :form-action="route('admin.permission.destroy', $permission->slug)"
                    confirm="Permission ini akan dilepaskan dari semua role."
                    :confirm-name="$permission->nama"
                    confirm-entity="permission" />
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
              <td colspan="{{ $isAdmin ? 6 + (int) $showActions : 5 }}" class="text-center text-muted py-4">
                {{ $search !== '' ? 'Tidak ada permission yang cocok dengan pencarian.' : 'Belum ada data permission.' }}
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
          Menampilkan {{ $permissions->firstItem() ?? 0 }}–{{ $permissions->lastItem() ?? 0 }} dari {{ $permissions->total() }} permission
        </div>
        <x-admin.table-page-size
          :per-page="$permissions->perPage()"
          :search="$search"
          :sort="$sort"
          :direction="$direction"
          table-key="permissions" />
      </div>

      <div class="admin-pagination-buttons">
        {{ $permissions->onEachSide(1)->links('pagination::bootstrap-5') }}
      </div>

    </div>

  </div>

</div>
@endsection