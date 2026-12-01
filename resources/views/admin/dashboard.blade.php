@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-page">
  <div class="page-heading">
    <div>
      <h1 class="page-title">Dashboard</h1>
      <p class="page-subtitle">Ringkasan data akses sistem RBAC</p>
    </div>
  </div>

  <div class="dashboard-content-grid">
    <section class="dashboard-card dashboard-chart-card" aria-labelledby="accessChartTitle">
      <div class="dashboard-chart-heading">
        <div>
          <h2 class="dashboard-chart-title" id="accessChartTitle">Komposisi akses aplikasi</h2>
          <p class="dashboard-chart-description">Perbandingan jumlah user, role, dan permission.</p>
        </div>
      </div>

      <div class="dashboard-chart-plot">
        <canvas
          id="accessSummaryChart"
          data-user-count="{{ $counts['users'] }}"
          data-role-count="{{ $counts['roles'] }}"
          data-permission-count="{{ $counts['permissions'] }}"
          role="img"
          aria-label="Grafik polar jumlah user {{ $counts['users'] }}, role {{ $counts['roles'] }}, dan permission {{ $counts['permissions'] }}">
          Grafik polar jumlah user, role, dan permission.
        </canvas>
      </div>
    </section>

    <aside class="dashboard-summary" aria-label="Informasi dan jumlah data aplikasi">
      <article class="dashboard-card welcome-card dashboard-welcome">
        <div class="welcome-details">
          <div class="welcome-avatar" aria-hidden="true">E</div>
          <div>
            <h2 class="welcome-title">Selamat datang kembali</h2>
            <p class="welcome-name">{{ auth()->user()->name }}</p>
          </div>
        </div>
      </article>

      <article class="dashboard-card stat-card">
        <div>
          <p class="stat-label">Total User</p>
          <p class="stat-value">{{ number_format($counts['users'], 0, ',', '.') }}</p>
        </div>
        <span class="stat-icon dashboard-stat-icon users" aria-hidden="true">
          <i class="bi bi-people-fill"></i>
        </span>
      </article>

      <article class="dashboard-card stat-card">
        <div>
          <p class="stat-label">Total Role</p>
          <p class="stat-value">{{ number_format($counts['roles'], 0, ',', '.') }}</p>
        </div>
        <span class="stat-icon dashboard-stat-icon roles" aria-hidden="true">
          <i class="bi bi-person-gear"></i>
        </span>
      </article>

      <article class="dashboard-card stat-card">
        <div>
          <p class="stat-label">Total Permission</p>
          <p class="stat-value">{{ number_format($counts['permissions'], 0, ',', '.') }}</p>
        </div>
        <span class="stat-icon dashboard-stat-icon permissions" aria-hidden="true">
          <i class="bi bi-shield-lock-fill"></i>
        </span>
      </article>
    </aside>
  </div>
</div>
@endsection

@push('script')
  @vite('resources/js/dashboard.js')
@endpush

