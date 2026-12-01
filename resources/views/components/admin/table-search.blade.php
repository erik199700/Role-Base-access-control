@props([
    'action',
    'search' => '',
    'inputId',
    'label',
    'placeholder',
])

<form action="{{ $action }}" method="GET" class="admin-search-form" data-live-search role="search" aria-label="{{ $label }}">
    <label class="visually-hidden" for="{{ $inputId }}">{{ $label }}</label>

    <div class="admin-search">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input
            type="search"
            id="{{ $inputId }}"
            name="search"
            value="{{ $search }}"
            maxlength="100"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            aria-controls="table-search-results">
        <a href="{{ $action }}"
            class="admin-search-clear"
            data-live-search-clear
            aria-label="Hapus kata pencarian"
            title="Hapus pencarian"
            @if ($search === '') hidden @endif>
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </a>
    </div>

    <p class="admin-search-status" data-live-search-status role="status" aria-live="polite" hidden></p>
</form>
