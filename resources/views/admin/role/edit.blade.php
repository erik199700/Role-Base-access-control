@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="admin-form-page admin-standard-form-page">

  <div class="admin-breadcrumb">
    <a href="{{ route('admin.role.index') }}">Role</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span>Edit</span>
  </div>

  <div class="admin-form-heading">
    <h2>Edit Role</h2>
    <p>Slug role tetap sama saat nama diperbarui.</p>
  </div>

  @if (auth()->user()->hasPermissionTo('edit-role'))
  <form action="{{ route('admin.role.update', $role->slug) }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="admin-form-card">
      <div class="admin-form-section">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="roleName">Nama Role <span class="required">*</span></label>
            <input
              type="text"
              name="nama"
              value="{{ old('nama', $role->nama) }}"
              class="form-control @error('nama') is-invalid @enderror"
              id="roleName"
              maxlength="100"
              placeholder="Masukkan nama role"
              required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label" for="slug">Slug <span class="required">*</span></label>
            <input type="text" id="slug" value="{{ $role->slug }}" name="slug" class="form-control" placeholder="otomatis-terisi" disabled>
          </div>
        </div>
      </div>
    </div>

    <div class="admin-form-footer d-flex flex-row flex-wrap align-items-center justify-content-start gap-2 p-0 bg-transparent border-0">
      <button type="submit" class="btn admin-btn-save">
        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
        Update
      </button>

      <a href="{{ route('admin.role.index') }}" class="btn admin-btn-cancel text-decoration-none">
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