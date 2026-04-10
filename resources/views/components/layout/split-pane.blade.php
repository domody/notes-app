<div class="flex flex-1 h-screen overflow-y-hidden">
    {{-- app sidebar --}}
    <x-nav.app-sidebar />

    {{-- note sidebar --}}
    @if(request()->is('notes*'))
        <x-note.note-panel />
    @endif
    
    {{-- content --}}
    <div class="flex-1 h-screen">
        {{ $slot }}
    </div>
</div>