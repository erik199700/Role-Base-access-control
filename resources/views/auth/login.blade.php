@extends('auth.auth')

@section('content')
  <div class="auth-container">
      <section class="auth-card" aria-labelledby="loginTitle">
        <div class="auth-brand">
          <div class="brand-badge" aria-hidden="true">
            <i class="bi bi-fingerprint"></i>
          </div>
          <h1 class="auth-title" id="loginTitle">E-Absensi</h1>
          <p class="auth-subtitle">Masuk ke panel administrasi sistem</p>
        </div>

      
        <div class="auth-alert" id="authAlert" role="alert" hidden>
          <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
          <span id="authAlertText">Email atau kata sandi yang Anda masukkan salah.</span>
        </div>

       
        <form id="loginForm" method="post" action="{{ route('login.store') }}" novalidate>
          @csrf
          <div class="form-group">
            <div class="form-label-row">
              <label class="field-label" for="email">Email</label>
            </div>
            <div class="input-box" id="emailBox">
              <i class="bi bi-person input-icon" aria-hidden="true"></i>
              <input id="email" name="email" type="text" class="@error('email') is-invalid @enderror" placeholder="nama@kampus.ac.id" autocomplete="username" required autofocus>
            </div>
          </div>

          <div class="form-group">
            <div class="form-label-row">
              <label class="field-label" for="password">Kata Sandi</label>
              <!-- <a class="forgot-link" href="#">Lupa kata sandi?</a> -->
            </div>
            <div class="input-box">
              <i class="bi bi-lock input-icon" aria-hidden="true"></i>
              <input class=" @error('password') is-invalid @enderror" id="password" name="password" type="password"
                placeholder="Kata sandi"
                autocomplete="current-password" required>
              <button class="toggle-password" type="button" data-toggle-target="password"
                data-toggle-label="kata sandi" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
          </div>

          <div class="remember-row">
            <label class="custom-check" for="remember">
              <input id="remember" name="remember" type="checkbox">
              <span>Ingat sesi saya</span>
            </label>
          </div>

          <button class="btn-submit" id="submitBtn" type="submit">
            <span>Masuk</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </button>
        </form>
      </section>
    </div>
@endsection