@php
    $navItems = [
        ['icon' => 'home', 'label' => 'Home', 'href' => route('home')],
        ['icon' => 'square-pen', 'label' => 'New Note', 'href' => route('notes.create')],
    ];
@endphp

<div class="w-14 h-screen border-r flex flex-col items-center justify-start gap-3">
    <div class="h-14 w-full border-b flex items-center justify-center">
        <x-ui.button variant="secondary" size="icon" href="{{ route('home') }}">
            <x-icons.notepad />
        </x-ui.button>
    </div>
    <x-nav.nav-section>
        @foreach($navItems as $item)
            <x-nav.nav-item :icon="$item['icon']" :label="$item['label']" :href="$item['href']" />
        @endforeach
    </x-nav.nav-section>
</div>