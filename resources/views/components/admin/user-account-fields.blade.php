<div class="col-md-6">
  <label class="form-label" for="nama">Nama User <span class="required">*</span></label>
  <input
    type="text"
    name="name"
    value="{{ old('name') }}"
    class="form-control @error('name') is-invalid @enderror"
    id="nama"
    maxlength="255"
    placeholder="Masukkan nama user"
    required>
  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-6">
  <label class="form-label" for="email">Email <span class="required">*</span></label>
  <input
    type="email"
    name="email"
    value="{{ old('email') }}"
    class="form-control @error('email') is-invalid @enderror"
    id="email"
    maxlength="255"
    placeholder="Masukkan email"
    required>
  @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-6">
  <label class="form-label" for="password">Password <span class="required">*</span></label>
  <div class="password-input-control">
    <input
      type="password"
      name="password"
      class="form-control @error('password') is-invalid @enderror"
      id="password"
      minlength="12"
      maxlength="64"
      autocomplete="new-password"
      placeholder="Minimal 12 karakter"
      required>
    <button
      class="password-visibility-toggle"
      type="button"
      data-toggle-target="password"
      data-toggle-label="kata sandi"
      aria-label="Tampilkan kata sandi"
      aria-pressed="false">
      <i class="bi bi-eye" aria-hidden="true"></i>
    </button>
  </div>
  @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-6">
  <label class="form-label" for="password-confirmation">Konfirmasi Password <span class="required">*</span></label>
  <div class="password-input-control">
    <input
      type="password"
      name="password_confirmation"
      class="form-control @error('password_confirmation') is-invalid @enderror"
      id="password-confirmation"
      minlength="12"
      maxlength="64"
      autocomplete="new-password"
      placeholder="Ulangi password"
      required>
    <button
      class="password-visibility-toggle"
      type="button"
      data-toggle-target="password-confirmation"
      data-toggle-label="konfirmasi kata sandi"
      aria-label="Tampilkan konfirmasi kata sandi"
      aria-pressed="false">
      <i class="bi bi-eye" aria-hidden="true"></i>
    </button>
  </div>
  @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
