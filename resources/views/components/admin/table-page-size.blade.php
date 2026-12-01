@props([
    'perPage',
    'search',
    'sort',
    'direction',
    'tableKey',
    'options' => [10, 20, 50],
])

<form class="admin-table-page-size" method="GET" action="{{ request()->url() }}">
    @if ($search !== '')
        <input type="hidden" name="search" value="{{ $search }}">
    @endif
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="direction" value="{{ $direction }}">

    <label for="table-page-size-{{ $tableKey }}">Baris</label>
    <select
        id="table-page-size-{{ $tableKey }}"
        name="per_page"
        data-table-page-size
        aria-label="Jumlah baris per halaman">
        @foreach ($options as $option)
            <option value="{{ $option }}" @selected((int) $perPage === $option)>
                {{ $option }}
            </option>
        @endforeach
    </select>
    <button type="submit">Terapkan</button>
</form>
