@props([
    'href' => '#',
    'icon' => null,
    'label' => '',
])

<x-ui.button size="icon" variant="ghost" href="{{ $href }}">
    @if($icon)
        <x-dynamic-component :component="'icons.' . $icon" />
    @endif
    {{ $slot }}
</x-ui.button>