@extends('layouts.app')

@section('title', 'Edit Permission Role')

@section('content')


{{-- FORM PERMISSION --}}



  <div class="user-info-card">

        <div class="user-info-icon">
            <i class="bi bi-person-circle"></i>
        </div>

        <div class="user-info-content">
            <span class="user-info-label">Informasi Role</span>

            <h5>{{ $role->nama }}</h5>

            <p>Berikan permission minimum yang dibutuhkan oleh role.</p>
        </div>

    </div>
<form
    action="{{ route('admin.role.permissions.update', $role) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    {{-- PERMISSION CONTAINER --}}
    <div class="permission-container">

        @forelse ($permissions->groupBy('modul') as $modul => $modulePermissions)

            <div class="permission-row">

                {{-- NAMA MODUL --}}
                <div class="module-info">
                    <strong>{{ $modul ?: 'Lainnya' }}</strong>
                    <small>
                        {{ $modulePermissions->count() }} Permission
                    </small>
                </div>

                {{-- DAFTAR PERMISSION --}}
                <div class="module-permissions">

                    @foreach ($modulePermissions as $permission)

                        {{-- Input lama diprioritaskan agar pilihan tetap terisi setelah validasi gagal. --}}
                        <label
                            class="permission-cell"
                            for="permission_{{ $permission->id }}"
                        >
                            <span class="permission-name">
                                {{ $permission->nama }}
                            </span>

                            <span class="permission-switch">
                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    id="permission_{{ $permission->id }}"
                                    {{ in_array(
                                        $permission->id,
                                        old('permissions', $rolePermissionIds)
                                    ) ? 'checked' : '' }}
                                >

                                <span class="switch-slider"></span>
                            </span>
                        </label>

                    @endforeach

                </div>

            </div>

        @empty

            <div class="permission-empty">
                <i class="bi bi-shield-exclamation"></i>
                <span>Belum ada Permission tersedia.</span>
            </div>

        @endforelse

    </div>

    {{-- TOMBOL AKSI --}}
    <div class="permission-footer">

        <a href="{{ route('admin.role.index') }}" class="permission-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <button type="submit" class="permission-save">
            <i class="bi bi-check2-circle"></i>
            Simpan Perubahan
        </button>

    </div>

</form>


@endsection


<style>

/* PERMISSION MATRIX */

.permission-container {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.permission-row {
    display: grid;
    grid-template-columns: 145px minmax(0, 1fr);
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    transition: .2s ease;
}

.permission-row:hover {
    background: var(--surface-soft);
}

/* MODULE INFO */

.module-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}

.module-info strong {
    font-size: 12px;
    font-weight: 700;
    color: var(--text);
}

.module-info small {
    font-size: 10px;
    color: var(--text-muted);
}

/* PERMISSION COLUMNS */

.module-permissions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(72px, 1fr));
    gap: 10px;
    align-items: center;
}

.permission-cell {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-width: 0;
    margin: 0;
    cursor: pointer;
}

.permission-name {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-muted);
    text-align: center;
    line-height: 1.3;
}

/* SWITCH */

.permission-switch {
    position: relative;
    display: inline-block;
    width: 32px;
    height: 17px;
}

.permission-switch input {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    margin: 0;
    cursor: pointer;
    z-index: 2;
}

.switch-slider {
    position: absolute;
    inset: 0;
    background: var(--border);
    border-radius: 20px;
    transition: .2s ease;
}

.switch-slider::before {
    content: "";
    position: absolute;
    width: 11px;
    height: 11px;
    top: 3px;
    left: 3px;
    background: white;
    border-radius: 50%;
    transition: .2s ease;
}

.permission-switch input:checked + .switch-slider {
    background: var(--accent);
}

.permission-switch input:checked + .switch-slider::before {
    transform: translateX(15px);
}

.permission-switch input:focus-visible + .switch-slider {
    outline: 2px solid var(--accent);
    outline-offset: 3px;
}

/* RESPONSIVE */

@media (max-width: 767px) {
    .permission-row {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .module-permissions {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px 6px;
    }
}

@media (max-width: 400px) {
    .module-permissions {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}


.permission-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 15px;
    padding: 13px 0;
    border-top: 1px solid var(--border);
}

.permission-back,
.permission-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 15px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.permission-back {
    color: var(--text-muted);
    background: var(--surface);
    border: 1px solid var(--border);
}

.permission-save {
    color: var(--on-accent);
    background: var(--accent);
    border: 1px solid var(--accent);
}

.permission-save:hover {
    background: var(--accent-hover);
    border-color: var(--accent-hover);
}

@media (max-width: 575px) {
    .permission-footer {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .permission-back,
    .permission-save {
        width: 100%;
    }
}


</style>