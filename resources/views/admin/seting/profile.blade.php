@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
{{-- Policy tetap menjadi otorisasi utama; kondisi ini hanya mengatur kontrol yang ditampilkan. --}}
@php($canUpdateProfile = auth()->user()->can('updateProfile', auth()->user()))
<div class="admin-form-page profile-settings-page">
  <div class="admin-form-heading">
    <h2>Pengaturan akun</h2>
    <p>Kelola informasi profil dan keamanan akun Anda.</p>
  </div>

  <form action="{{ route($routePrefix . '.update.profile') }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="admin-form-card">
      <section class="admin-form-section" aria-labelledby="profileSectionTitle">
        <div class="admin-section-heading">
          <div class="admin-section-icon" aria-hidden="true">
            <i class="bi bi-person"></i>
          </div>
          <div>
            <h5 id="profileSectionTitle">Informasi profil</h5>
            <p>Perbarui nama dan alamat email yang terhubung ke akun Anda.</p>
          </div>
        </div>

        <div class="row g-3 profile-settings-fields">
          <div class="col-md-6">
            <label class="form-label" for="name">Nama lengkap <span class="required">*</span></label>
            <input id="name" name="name" type="text"
              class="form-control @error('name') is-invalid @enderror"
              value="{{ old('name', auth()->user()->name) }}"
              autocomplete="name" maxlength="255" required @disabled(! $canUpdateProfile)>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="email">Alamat email <span class="required">*</span></label>
            <input id="email" name="email" type="email"
              class="form-control @error('email') is-invalid @enderror"
              value="{{ old('email', auth()->user()->email) }}"
              autocomplete="email" maxlength="255" required @disabled(! $canUpdateProfile)>
          </div>
        </div>
      </section>

      <section class="admin-form-section" aria-labelledby="passwordSectionTitle">
        <div class="admin-section-heading">
          <div class="admin-section-icon" aria-hidden="true">
            <i class="bi bi-shield-lock"></i>
          </div>
          <div>
            <h5 id="passwordSectionTitle">Ganti kata sandi (opsional)</h5>
            <p>Isi bagian ini hanya jika ingin mengganti kata sandi. </p>
          </div>
        </div>

        <div class="row g-3 profile-settings-fields">
          <div class="col-md-6">
            <label class="form-label" for="current_password">Kata sandi saat ini</label>
            <div class="password-input-control">
              <input id="current_password" name="current_password" type="password"
                class="form-control @error('current_password') is-invalid @enderror"
                autocomplete="current-password" @disabled(! $canUpdateProfile)>
              <button class="password-visibility-toggle" type="button" data-toggle-target="current_password"
                data-toggle-label="kata sandi saat ini" aria-label="Tampilkan kata sandi saat ini"
                aria-pressed="false" @disabled(! $canUpdateProfile)>
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            <div class="form-text">Wajib diisi untuk memverifikasi perubahan kata sandi; tidak diperlukan untuk mengubah nama atau email.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="password">Kata sandi baru</label>
            <div class="password-input-control">
              <input id="password" name="password" type="password"
                class="form-control @error('password') is-invalid @enderror"
                autocomplete="new-password" minlength="12" maxlength="64" @disabled(! $canUpdateProfile)>
              <button class="password-visibility-toggle" type="button" data-toggle-target="password"
                data-toggle-label="kata sandi baru" aria-label="Tampilkan kata sandi baru"
                aria-pressed="false" @disabled(! $canUpdateProfile)>
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            <div class="form-text">Gunakan 12–64 karakter.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Konfirmasi kata sandi baru</label>
            <div class="password-input-control">
              <input id="password_confirmation" name="password_confirmation" type="password"
                class="form-control @error('password') is-invalid @enderror"
                autocomplete="new-password" @disabled(! $canUpdateProfile)>
              <button class="password-visibility-toggle" type="button" data-toggle-target="password_confirmation"
                data-toggle-label="konfirmasi kata sandi baru" aria-label="Tampilkan konfirmasi kata sandi baru"
                aria-pressed="false" @disabled(! $canUpdateProfile)>
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
          </div>
        </div>
      </section>

      <div class="admin-form-footer">
        <a href="{{ route($routePrefix . '.dashboard') }}" class="btn admin-btn-cancel text-decoration-none">
          <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
          Kembali
        </a>
        @if ($canUpdateProfile)
          <button type="submit" class="btn admin-btn-save">
            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
            Simpan perubahan
          </button>
        @endif
      </div>
    </div>
  </form>
</div>
@endsection
