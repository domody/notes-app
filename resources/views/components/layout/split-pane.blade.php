<div class="flex flex-1 h-screen overflow-y-hidden">
    {{-- app sidebar --}}
    <x-nav.app-sidebar />

    {{-- note sidebar --}}
    @if(request()->is('notes*'))
        <div class="w-80 h-screen border-r bg-blue-500"></div>
    @endif
    
    {{-- content --}}
    <div class="flex-1 h-screen">
        {{ $slot }}
    </div>
</div>