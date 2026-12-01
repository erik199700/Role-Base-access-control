@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="admin-form-page">
  

  <!-- PAGE HEADING -->
  <div class="admin-form-heading">
    <h2>Tambah User Baru</h2>
    <p>Lengkapi data pengguna di bawah ini.</p>
  </div>



 @if (auth()->user()->hasPermissionTo('create-user'))
    <!-- FORM CARD -->
  <form action="{{ route('user.store') }}" method="POST">
    @csrf

    <div class="admin-form-card">

      <!-- SECTION 1: INFORMASI PRIBADI -->
      <div class="admin-form-section">

        <div class="admin-section-heading">
          <div class="admin-section-icon">
            <i class="bi bi-person"></i>
          </div>

          <div>
            <h5>Informasi User</h5>
            <p>Semua kolom bertanda <span class="required">*</span> wajib diisi.</p>
          </div>
        </div>

        <div class="row g-3">

          <x-admin.user-account-fields />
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
          Tambah
        </button>

      </div>

    </div>

  </form>
 @endif

</div>
@endsection
