@props([
    'variant' => 'edit',
    'icon' => 'bi-pencil-square',
    'label' => 'Aksi',
    'href' => null,
    'formAction' => null,
    'confirm' => null,
    'confirmName' => null,
    'confirmEntity' => null,
    'disabled' => false,
    'text' => null,
])

@php
    $classes = 'admin-action-menu-item ' . $variant;
@endphp

@if ($disabled)
    <button type="button" class="{{ $classes }}" title="{{ $label }}" aria-label="{{ $label }}" disabled>
        <i class="bi {{ $icon }}" aria-hidden="true"></i>
        @if ($text)
            <span>{{ $text }}</span>
        @endif
    </button>
@elseif ($href)
    <a href="{{ $href }}" class="{{ $classes }}" title="{{ $label }}" aria-label="{{ $label }}">
        <i class="bi {{ $icon }}" aria-hidden="true"></i>
        @if ($text)
            <span>{{ $text }}</span>
        @endif
    </a>
@elseif ($formAction)
    <form class="admin-action-menu-form" action="{{ $formAction }}" method="POST"
        @if ($confirm) data-delete-confirm data-confirm-name="{{ $confirmName }}"
            data-confirm-entity="{{ $confirmEntity }}" data-confirm-message="{{ $confirm }}" @endif>
        @csrf
        @method('DELETE')

        <button type="submit" class="{{ $classes }}" title="{{ $label }}" aria-label="{{ $label }}">
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
            @if ($text)
                <span>{{ $text }}</span>
            @endif
        </button>
    </form>
@endif
