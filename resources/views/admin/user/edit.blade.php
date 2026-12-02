@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="admin-form-page admin-standard-form-page">

  <div class="admin-breadcrumb">
    <a href="{{ route('admin.user.index') }}">User</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span>Edit</span>
  </div>

  <div class="admin-form-heading">
    <h2>Edit User</h2>
    <p>Perbarui data pengguna dengan benar.</p>
  </div>

  @if (auth()->user()->hasPermissionTo('edit-user'))
  <form action="{{ route('admin.user.update', $user) }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="admin-form-card">
      <div class="admin-form-section">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="nama">Nama User <span class="required">*</span></label>
            <input
              type="text"
              name="name"
              value="{{ old('name', $user->name) }}"
              class="form-control @error('name') is-invalid @enderror"
              id="nama"
              maxlength="255"
              placeholder="Masukkan nama user"
              required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label" for="email">Email <span class="required">*</span></label>
            <input
              type="email"
              name="email"
              value="{{ old('email', $user->email) }}"
              class="form-control @error('email') is-invalid @enderror"
              id="email"
              maxlength="255"
              placeholder="Masukkan email"
              required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label" for="password">Password Baru</label>
            <div class="password-input-control">
              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Minimal 12 karakter">
              <button class="password-visibility-toggle" type="button" data-toggle-target="password"
                data-toggle-label="kata sandi baru" aria-label="Tampilkan kata sandi baru" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label" for="password-confirmation">Konfirmasi Password Baru</label>
            <div class="password-input-control">
              <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" id="password-confirmation" placeholder="Ulangi password baru">
              <button class="password-visibility-toggle" type="button" data-toggle-target="password-confirmation"
                data-toggle-label="konfirmasi kata sandi baru" aria-label="Tampilkan konfirmasi kata sandi baru" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>
      </div>
    </div>

    <div class="admin-form-footer d-flex flex-row flex-wrap align-items-center justify-content-start gap-2 p-0 bg-transparent border-0">
      <button type="submit" class="btn admin-btn-save">
        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
        Update
      </button>

      <a href="{{ route('admin.user.index') }}" class="btn admin-btn-cancel text-decoration-none">
        Batal
      </a>
    </div>
  </form>
  @endif

</div>
@endsection
