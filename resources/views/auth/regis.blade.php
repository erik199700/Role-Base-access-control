@extends('auth.auth')

@section('content')
  <div class="auth-container">
      <section class="auth-card" aria-labelledby="registerTitle">
        <div class="auth-brand">
          <div class="brand-badge" aria-hidden="true">
            <i class="bi bi-person-plus"></i>
          </div>
          <h1 class="auth-title" id="registerTitle">Daftar Akun</h1>
          <p class="auth-subtitle">Buat akun baru untuk E-Absensi</p>
        </div>

        <form id="registerForm"
          method="post"
          action="{{ route('registrasi.store') }}">
          @csrf

          <div class="form-group">
            <label class="field-label" for="name">Nama</label>
            <div class="input-box @error('name') is-invalid @enderror">
              <i class="bi bi-person input-icon" aria-hidden="true"></i>
              <input id="name" name="name" type="text"
                value="{{ old('name') }}"
                placeholder="Nama lengkap"
                autocomplete="name" required autofocus>
            </div>
          </div>

          <div class="form-group">
            <label class="field-label" for="email">Email</label>
            <div class="input-box @error('email') is-invalid @enderror">
              <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
              <input id="email" name="email" type="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                autocomplete="email" required>
            </div>
          </div>

          <div class="form-group">
            <label class="field-label" for="password">Password</label>
            <div class="input-box @error('password') is-invalid @enderror">
              <i class="bi bi-lock input-icon" aria-hidden="true"></i>
              <input id="password" name="password" type="password"
                placeholder="Minimal 12 karakter"
                autocomplete="new-password" required>
              <button class="toggle-password" type="button" data-toggle-target="password"
                data-toggle-label="kata sandi" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            <div class="password-meter" aria-hidden="true">
              <div class="meter-bars" id="meterBars">
                <span class="meter-bar"></span>
                <span class="meter-bar"></span>
                <span class="meter-bar"></span>
                <span class="meter-bar"></span>
              </div>
              <span class="meter-label" id="meterLabel">Kosong</span>
            </div>
          </div>

          <div class="form-group">
            <label class="field-label" for="passwordConfirmation">Konfirmasi Password</label>
            <div class="input-box @error('password_confirmation') is-invalid @enderror">
              <i class="bi bi-shield-check input-icon" aria-hidden="true"></i>
              <input id="passwordConfirmation" name="password_confirmation" type="password"
                placeholder="Ulangi password"
                autocomplete="new-password" required>
              <button class="toggle-password" type="button" data-toggle-target="passwordConfirmation"
                data-toggle-label="konfirmasi kata sandi" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
          </div>

          <button class="btn-submit" id="submitBtn" type="submit">
            <span>Daftar</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </button>
        </form>

        <div class="auth-switch">
          Sudah punya akun?
          <a class="inline-link" href="{{ route('login') }}">Masuk</a>
        </div>
      </section>

    </div>
@endsection