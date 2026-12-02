@extends('layouts.app')

@section('title', 'Edit Permission')

@section('content')
<div class="admin-form-page admin-standard-form-page">
  <div class="admin-breadcrumb">
    <a href="{{ route('admin.permission.index') }}">Permission</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span>Edit</span>
  </div>

  <div class="admin-form-heading">
    <h2>Edit Permission</h2>
    <p>Slug permission dibuat otomatis berdasarkan nama.</p>
  </div>

  @if (auth()->user()->hasPermissionTo('edit-permission'))
  <form action="{{ route('admin.permission.update', $permission->slug) }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="admin-form-card">
      <div class="admin-form-section">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="roleName">Nama Permission <span class="required">*</span></label>
            <input
              type="text"
              name="nama"
              value="{{ old('nama', $permission->nama) }}"
              class="form-control @error('nama') is-invalid @enderror"
              id="roleName"
              maxlength="100"
              placeholder="Masukkan nama permission"
              required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label" for="slug">Slug (otomatis)</label>
            <input type="text" id="slug" value="{{ old('slug', $permission->slug) }}" name="slug" class="form-control" placeholder="otomatis-terisi" disabled>
          </div>

          <div class="col-12">
            <label class="form-label" for="modul">Modul <span class="required">*</span></label>
            <input
              type="text"
              name="modul"
              value="{{ old('modul', $permission->modul) }}"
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
        Update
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