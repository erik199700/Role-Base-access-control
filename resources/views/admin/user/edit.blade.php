@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="admin-form-page">
  

  <!-- PAGE HEADING -->
  <div class="admin-form-heading">
    <h2>Edit User</h2>
  </div>



 @if (auth()->user()->hasPermissionTo('edit-user'))
    <!-- FORM CARD -->
  <form action="{{ route('user.update', $user) }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="admin-form-card">

      <!-- SECTION 1: INFORMASI PRIBADI -->
      <div class="admin-form-section">

        <div class="admin-section-heading">
          <div class="admin-section-icon">
            <i class="bi bi-person"></i>
          </div>

          <div>
            <h5>Informasi User</h5>
            <p>Perbarui data pengguna dengan benar.</p>
          </div>
        </div>

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label" for="nama">
              Nama User <span class="required">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" id="nama" placeholder="Masukkan nama user">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="email">
              Email <span class="required">*</span>
            </label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Masukkan email">
          </div>

          <div class="col-md-6">
            <label class="form-label" for="password">
            Password Baru
            </label>
            <div class="password-input-control">
              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Minimal 12 karakter">
              <button class="password-visibility-toggle" type="button" data-toggle-target="password"
                data-toggle-label="kata sandi baru" aria-label="Tampilkan kata sandi baru" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="password-confirmation">
            Konfirmasi Password Baru
            </label>
            <div class="password-input-control">
              <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" id="password-confirmation" placeholder="Ulangi password baru">
              <button class="password-visibility-toggle" type="button" data-toggle-target="password-confirmation"
                data-toggle-label="konfirmasi kata sandi baru" aria-label="Tampilkan konfirmasi kata sandi baru" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
          </div>
          


        </div>

      </div>



      <!-- FORM FOOTER -->
      <div class="admin-form-footer">

        <a href="{{ route('user.index') }}" class="btn admin-btn-cancel text-decoration-none">
          <i class="bi bi-arrow-left me-1"></i>
          Kembali
        </a>

        <button type="submit" class="btn admin-btn-save">
          <i class="bi bi-check-lg me-1"></i>
          Update
        </button>

      </div>

    </div>

  </form>
 @endif

</div>
@endsection
