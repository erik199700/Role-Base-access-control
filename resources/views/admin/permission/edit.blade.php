@extends('layouts.app')

@section('title', 'Edit Permission')

@section('content')
<div class="admin-form-page">


  <!-- PAGE HEADING -->
  <div class="admin-form-heading">
    <h2>Edit Permission</h2>
    <p>Slug permission dibuat otomatis berdasarkan nama.</p>
  </div>



  <!-- FORM CARD -->
  @if (auth()->user()->hasPermissionTo('edit-permission'))
    <form action="{{ route('permission.update', $permission->slug) }}" method="POST">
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
            <h5>Informasi Permission</h5>
            <p>Slug akan diperbarui otomatis saat nama permission diubah.</p>
          </div>
        </div>

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label" for="roleName">
              Nama Permission <span class="required">*</span>
            </label>
            <input type="text" name="nama" value="{{ old('nama', $permission->nama) }}" class="form-control @error('nama') is-invalid @enderror" id="roleName" placeholder="Masukkan nama permission">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="slug">
              Slug (otomatis)
            </label>
            <input type="text" id="slug" value="{{ old('slug', $permission->slug) }}" name="slug" class="form-control" placeholder="otomatis-terisi" disabled>
          </div>

          <div class="col-md-12">
            <label class="form-label" for="modul">
              Modul <span class="required">*</span>
            </label>
            <input type="text" name="modul" value="{{ old('modul', $permission->modul) }}" class="form-control @error('modul') is-invalid @enderror" id="modul" placeholder="Masukkan nama modul">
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
          Update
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

    roleNameInput.addEventListener('input', function () {
        slugInput.value = toSlug(this.value);
    });
});

</script>
@endpush