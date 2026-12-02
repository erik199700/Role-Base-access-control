@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-page pt-3">
  <div class="page-heading">
    <div>
      <h1 class="page-title">Dashboard</h1>
      <p class="page-subtitle">Ringkasan fitur berdasarkan permission akun Anda</p>
    </div>
  </div>

  <div class="dashboard-content-grid">
    {{-- Bagian dashboard dirender berdasarkan seluruh permission yang dimiliki lintas role. --}}
    @if ($canViewAdminDashboard)
    <aside class="dashboard-summary" aria-label="Informasi dan jumlah data aplikasi">
      <article class="dashboard-card stat-card dashboard-stat-card users">
        <div class="dashboard-stat-heading">
          <p class="stat-label">Total User</p>
          <span class="stat-icon dashboard-stat-icon users" aria-hidden="true">
            <i class="bi bi-people-fill"></i>
          </span>
        </div>
        <p class="stat-value">{{ number_format($counts['users'], 0, ',', '.') }}</p>
        <svg class="dashboard-stat-sparkline" viewBox="0 0 320 56" preserveAspectRatio="none" aria-hidden="true" focusable="false">
          <path class="sparkline-area" d="M0 39 C20 36 22 43 40 38 S68 33 82 39 S107 44 124 36 S153 32 169 38 S197 43 212 35 S244 31 258 39 S289 45 301 33 S313 25 320 17 L320 56 L0 56 Z"></path>
          <path class="sparkline-line" d="M0 39 C20 36 22 43 40 38 S68 33 82 39 S107 44 124 36 S153 32 169 38 S197 43 212 35 S244 31 258 39 S289 45 301 33 S313 25 320 17"></path>
        </svg>
      </article>

      <article class="dashboard-card stat-card dashboard-stat-card roles">
        <div class="dashboard-stat-heading">
          <p class="stat-label">Total Role</p>
          <span class="stat-icon dashboard-stat-icon roles" aria-hidden="true">
            <i class="bi bi-person-gear"></i>
          </span>
        </div>
        <p class="stat-value">{{ number_format($counts['roles'], 0, ',', '.') }}</p>
        <svg class="dashboard-stat-sparkline" viewBox="0 0 320 56" preserveAspectRatio="none" aria-hidden="true" focusable="false">
          <path class="sparkline-area" d="M0 43 C17 34 31 38 43 41 S65 47 80 37 S101 32 118 39 S143 45 158 35 S181 29 198 38 S222 47 239 37 S263 33 279 39 S301 42 320 20 L320 56 L0 56 Z"></path>
          <path class="sparkline-line" d="M0 43 C17 34 31 38 43 41 S65 47 80 37 S101 32 118 39 S143 45 158 35 S181 29 198 38 S222 47 239 37 S263 33 279 39 S301 42 320 20"></path>
        </svg>
      </article>

      <article class="dashboard-card stat-card dashboard-stat-card permissions">
        <div class="dashboard-stat-heading">
          <p class="stat-label">Total Permission</p>
          <span class="stat-icon dashboard-stat-icon permissions" aria-hidden="true">
            <i class="bi bi-shield-lock-fill"></i>
          </span>
        </div>
        <p class="stat-value">{{ number_format($counts['permissions'], 0, ',', '.') }}</p>
        <svg class="dashboard-stat-sparkline" viewBox="0 0 320 56" preserveAspectRatio="none" aria-hidden="true" focusable="false">
          <path class="sparkline-area" d="M0 38 C18 43 29 36 44 40 S67 46 83 36 S109 31 124 39 S146 44 163 37 S187 29 204 36 S227 43 244 34 S266 31 282 39 S301 38 320 16 L320 56 L0 56 Z"></path>
          <path class="sparkline-line" d="M0 38 C18 43 29 36 44 40 S67 46 83 36 S109 31 124 39 S146 44 163 37 S187 29 204 36 S227 43 244 34 S266 31 282 39 S301 38 320 16"></path>
        </svg>
      </article>
    </aside>
    @endif

    @if ($canViewDosenDashboard)
      @include('dosen.dashboard')
    @endif

    @if ($canViewMahasiswaDashboard)
      @include('mahasiswa.dashboard')
    @endif
  </div>
</div>
@endsection

@push('script')
  @vite('resources/js/dashboard.js')
@endpush

