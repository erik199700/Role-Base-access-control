@props(['label'])

<details class="admin-row-actions">
    <summary class="admin-row-actions-trigger" aria-label="{{ $label }}" title="Aksi">
        <i class="bi bi-three-dots" aria-hidden="true"></i>
        <span class="visually-hidden">{{ $label }}</span>
    </summary>
    <div class="admin-row-actions-menu">
        <p>Aksi</p>
        {{ $slot }}
    </div>
</details>
