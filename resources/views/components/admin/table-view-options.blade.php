@props([
    'columns',
    'mobileHidden' => [],
])

<details class="admin-table-view-options">
    <summary aria-label="Atur kolom tabel">
        <i class="bi bi-sliders" aria-hidden="true"></i>
        <span>Kolom</span>
    </summary>
    <div class="admin-table-view-menu">
        <p>Kolom yang ditampilkan</p>
        @foreach ($columns as $key => $label)
            <label>
                <input
                    type="checkbox"
                    data-table-column-toggle="{{ $key }}"
                    @if (in_array($key, $mobileHidden, true)) data-mobile-hidden="true" @endif
                    checked>
                <span>{{ $label }}</span>
            </label>
        @endforeach
    </div>
</details>
