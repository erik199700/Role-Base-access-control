
@extends('layouts.app')

@section('title', 'Pengaturan Role User')

@section('content')

<div class="user-page">



    {{-- PAGE HEADING --}}
    <div class="page-heading">
        <div>
            <h2>Pengaturan Role User</h2>
            <p>Atur hak akses role untuk pengguna.</p>
        </div>
    </div>

    {{-- USER INFORMATION --}}
    <div class="user-info-card">

        <div class="user-info-icon">
            <i class="bi bi-person-circle"></i>
        </div>

        <div class="user-info-content">
            <span class="user-info-label">Informasi Pengguna</span>

            <h5>{{ $user->name }}</h5>

            <p>
                <i class="bi bi-envelope"></i>
                {{ $user->email }}
            </p>
        </div>

    </div>

    {{-- ROLE FORM --}}
    <div class="user-role-card">

        <div class="role-card-header">
            <div>
                <h5>Pilih Role</h5>
                <p>Aktifkan role yang akan diberikan kepada pengguna.</p>
            </div>

            <span class="role-total">
                {{ $roles->count() }} Role
            </span>
        </div>

       @if (auth()->user()->hasPermissionTo('user-edit-role'))
            {{-- Role admin tidak disediakan oleh controller untuk assignment ke user lain. --}}
            <form action="{{ route('admin.user.roles.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            {{-- ROLE LIST --}}
            <div class="role-list">

                @forelse ($roles as $role)
                  <div class="role-item">
                    <div class="role-info">
                      <div class="role-icon">
                        <i class="bi bi-shield-check"></i>
                      </div>
                      <div class="role-description">
                        <h6>{{ $role->nama }}</h6>
                        <small>{{ $role->slug }}</small>
                      </div>
                    </div>
                    <div class="role-switch">
                      <div class="form-check form-switch">
                          <input
                              class="form-check-input"
                              type="checkbox"
                              role="switch"
                              name="roles[]"
                              value="{{ $role->id }}"
                              id="role_{{ $role->id }}"
                              {{ in_array($role->id, $userRoleIds) ? 'checked' : '' }}
                          >
                          <label
                              class="form-check-label"
                              for="role_{{ $role->id }}"
                          >
                              Aktif
                          </label>
                      </div>
                    </div>
                      
                  </div>
                @empty

                    <div class="role-empty">
                        <i class="bi bi-shield-exclamation"></i>
                        <p>Belum ada role yang tersedia.</p>
                    </div>

                @endforelse

            </div>

            {{-- FORM FOOTER --}}
            <div class="role-form-footer">

                <a href="{{ route('admin.user.index') }}"
                   class="btn-outline-soft">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit" class="btn-solid">
                    <i class="bi bi-check-circle"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>
       @endif

    </div>

</div>

@endsection
