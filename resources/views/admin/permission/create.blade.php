@extends('layouts.app')

@section('title', 'Tambah Permission')

@section('content')
<div class="admin-form-page admin-standard-form-page">
  <div class="admin-breadcrumb">
    <a href="{{ route('admin.permission.index') }}">Permission</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span>Tambah</span>
  </div>

  <div class="admin-form-heading">
    <h2>Tambah Permission Baru</h2>
    <p>Slug dibuat otomatis berdasarkan nama permission.</p>
  </div>

  @if (auth()->user()->hasPermissionTo('create-permission'))
  <form action="{{ route('admin.permission.store') }}" method="POST">
    @csrf

    <div class="admin-form-card">
      <div class="admin-form-section">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="roleName">Nama Permission <span class="required">*</span></label>
            <input
              type="text"
              name="nama"
              value="{{ old('nama') }}"
              class="form-control @error('nama') is-invalid @enderror"
              id="roleName"
              maxlength="100"
              placeholder="Masukkan nama permission"
              required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label" for="slug">Slug <span class="required">*</span></label>
            <input type="text" id="slug" name="slug" class="form-control" placeholder="otomatis-terisi" disabled>
          </div>

          <div class="col-12">
            <label class="form-label" for="modul">Modul <span class="required">*</span></label>
            <input
              type="text"
              name="modul"
              value="{{ old('modul') }}"
              class="form-control @error('modul') is-invalid @enderror"
              id="modul"
              maxlength="100"
              placeholder="Masukkan nama modul"
              required>
            @error('modul') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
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

      <a href="{{ route('admin.permission.index') }}" class="btn admin-btn-cancel text-decoration-none">
        Batal
      </a>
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

    slugInput.value = toSlug(roleNameInput.value);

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