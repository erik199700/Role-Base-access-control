@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="admin-form-page admin-standard-form-page">

  <div class="admin-breadcrumb">
    <a href="{{ route('admin.user.index') }}">User</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span>Tambah</span>
  </div>

  <div class="admin-form-heading">
    <h2>Tambah User Baru</h2>
    <p>Lengkapi data pengguna di bawah ini.</p>
  </div>

  @if (auth()->user()->hasPermissionTo('create-user'))
  <form action="{{ route('admin.user.store') }}" method="POST">
    @csrf

    <div class="admin-form-card">
      <div class="admin-form-section">
        <div class="row g-3">
          <x-admin.user-account-fields />
        </div>
      </div>
    </div>

    <div class="admin-form-footer d-flex flex-row flex-wrap align-items-center justify-content-start gap-2 p-0 bg-transparent border-0">
      <button type="submit" class="btn admin-btn-save">
        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
        Tambah
      </button>

      <button type="submit" name="after_create" value="create_another" class="btn admin-btn-cancel">
        Tambah &amp; buat lagi
      </button>

      <a href="{{ route('admin.user.index') }}" class="btn admin-btn-cancel text-decoration-none">
        Batal
      </a>
    </div>
  </form>
  @endif

</div>
@endsection
