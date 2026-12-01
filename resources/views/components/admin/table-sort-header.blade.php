@props([
    'label',
    'field',
    'sort',
    'direction',
    'mobileHidden' => false,
])

@php
    $isActive = $sort === $field;
    $nextDirection = $isActive && $direction === 'asc' ? 'desc' : 'asc';
    $query = request()->query();
    unset($query['page']);
    $query['sort'] = $field;
    $query['direction'] = $nextDirection;
    $sortUrl = request()->url();

    if ($query !== []) {
        $sortUrl .= '?' . http_build_query($query);
    }

    $sortIcon = $isActive
        ? ($direction === 'asc' ? 'bi-arrow-up-short' : 'bi-arrow-down-short')
        : 'bi-arrow-down-up';
@endphp

<th
    scope="col"
    data-column-key="{{ $field }}"
    @if ($mobileHidden) data-mobile-hidden="true" @endif
    aria-sort="{{ $isActive ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
    <a class="admin-table-sort" href="{{ $sortUrl }}">
        <span>{{ $label }}</span>
        <i class="bi {{ $sortIcon }}" aria-hidden="true"></i>
        <span class="visually-hidden">
            Urutkan {{ $nextDirection === 'asc' ? 'menaik' : 'menurun' }}
        </span>
    </a>
</th>
