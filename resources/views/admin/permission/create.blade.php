@extends('layouts.app')

@section('title', 'Tambah Permission')

@section('content')
<div class="admin-form-page">
 

  <!-- BREADCRUMB -->
  <div class="admin-breadcrumb">
            <span>Permission</span>
            <i class="bi bi-chevron-right"></i>
            <span>Tambah</span>
        </div>

  <!-- PAGE HEADING -->
  <div class="admin-form-heading">
    <h2>Tambah Permission Baru</h2>
    <p>Slug dibuat otomatis berdasarkan nama permission.</p>
  </div>



  <!-- FORM CARD -->
  @if (auth()->user()->hasPermissionTo('create-permission'))
    <form action="{{ route('permission.store') }}" method="POST">
    @csrf

    <div class="admin-form-card">

      <!-- SECTION 1: INFORMASI PRIBADI -->
      <div class="admin-form-section">

        <div class="admin-section-heading">
          <div class="admin-section-icon">
            <i class="bi bi-person"></i>
          </div>

          <div>
            <h5>Informasi Permission</h5>
            <p>Slug dibuat otomatis berdasarkan nama permission.</p>
          </div>
        </div>

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label" for="roleName">
              Nama Permission <span class="required">*</span>
            </label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" id="roleName" placeholder="Masukkan nama permission">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="slug">
              Slug <span class="required">*</span>
            </label>
            <input type="text" id="slug" name="slug" class="form-control" placeholder="otomatis-terisi" disabled>
          </div>

          <div class="col-md-12">
            <label class="form-label" for="modul">
              Modul <span class="required">*</span>
            </label>
            <input type="text" name="modul" value="{{ old('modul') }}" class="form-control @error('modul') is-invalid @enderror" id="modul" placeholder="Masukkan nama modul">
          </div>


        </div>

      </div>



      <!-- FORM FOOTER -->
      <div class="admin-form-footer">

        <a href="{{ route('permission.index') }}" class="btn admin-btn-cancel">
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

@push('script')
<script>
  
document.addEventListener('DOMContentLoaded', function () {
    const roleNameInput = document.getElementById('roleName');
    const slugInput = document.getElementById('slug');

    // Menandai apakah slug sudah diedit secara manual.
    let isSlugManuallyEdited = false;

    function toSlug(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9\s-]/g, '') // Hapus karakter khusus.
            .replace(/\s+/g, '-')         // Spasi menjadi tanda hubung.
            .replace(/-+/g, '-')          // Hilangkan tanda hubung ganda.
            .replace(/^-|-$/g, '');       // Hapus tanda hubung di awal/akhir.
    }

    // Jika elemen nama dan slug tersedia.
    if (!roleNameInput || !slugInput) {
        return;
    }

    // Generate slug otomatis berdasarkan nama.
    roleNameInput.addEventListener('input', function () {
        if (!isSlugManuallyEdited) {
            slugInput.value = toSlug(this.value);
        }
    });

    // Jika slug diedit manual, gunakan nilai manual tersebut.
    slugInput.addEventListener('input', function () {
        isSlugManuallyEdited = this.value.trim().length > 0;
        this.value = toSlug(this.value);
    });
});

</script>
@endpush