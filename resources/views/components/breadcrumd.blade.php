@props(['items' => []])

<!-- BREADCRUMB -->
<div class="admin-breadcrumb">
    @foreach ($items as $item)
        @if (!empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span>{{ $item['label'] }}</span>
        @endif

        @if (!$loop->last)
            <i class="bi bi-chevron-right"></i>
        @endif
    @endforeach
</div>