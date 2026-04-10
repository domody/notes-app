@props([
    'href' => '#',
    'icon' => null,
    'label' => '',
])

<a href="{{ $href }}" title="{{ $label }}">
    <x-ui.button size="icon" variant="ghost">
        @if($icon)
            <x-dynamic-component :component="'icons.' . $icon" />
        @endif
        {{ $slot }}
    </x-ui.button>
</a>