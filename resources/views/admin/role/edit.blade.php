@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="admin-form-page">
  

  <!-- PAGE HEADING -->
  <div class="admin-form-heading">
    <h2>Edit Role</h2>
    <p>Slug role tetap sama saat nama diperbarui.</p>
  </div>



  <!-- FORM CARD -->
  @if (auth()->user()->hasPermissionTo('edit-role'))
    <form action="{{ route('role.update', $role->slug) }}" method="POST">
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
            <h5>Informasi Role</h5>
            <p>Perbarui nama role dengan benar.</p>
          </div>
        </div>

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label" for="roleName">
              Nama Role <span class="required">*</span>
            </label>
            <input type="text" name="nama" value="{{ $role->nama }}" class="form-control @error('nama') is-invalid @enderror" id="roleName" placeholder="Masukkan nama role">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="slug">
              Slug <span class="required">*</span>
            </label>
            <input type="text" id="slug" value="{{ $role->slug }}" name="slug" class="form-control" placeholder="otomatis-terisi" disabled>
          </div>


        </div>

      </div>



      <!-- FORM FOOTER -->
      <div class="admin-form-footer">

        <a href="{{ route('role.index') }}" class="btn admin-btn-cancel text-decoration-none">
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
    let isSlugManuallyEdited = false;

    function toSlug(text) {
      return text
        .toString()
        .toLowerCase()
        .trim()
        .normalize('NFD')                   // pisahkan karakter aksen/simbol
        .replace(/[\u0300-\u036f]/g, '')   // hapus tanda aksen
        .replace(/[^a-z0-9\s-]/g, '')      // hapus karakter selain huruf, angka, spasi, strip
        .replace(/\s+/g, '-')              // ganti spasi dengan tanda hubung (-)
        .replace(/-+/g, '-');              // cegah tanda hubung ganda (--)
    }

    roleNameInput.addEventListener('input', function () {
      if (!isSlugManuallyEdited) {
        slugInput.value = toSlug(this.value);
      }
    });

    // Jika user mengedit kolom slug secara manual, jangan timpa lagi
    slugInput.addEventListener('input', function () {
      isSlugManuallyEdited = this.value.trim().length > 0;
      this.value = toSlug(this.value);
    });
  });
</script>
@endpush