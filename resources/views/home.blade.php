<x-layout.app-shell title="Dashboard">
    <div class="flex-1 w-full min-h-screen flex flex-col py-16 gap-8 px-4 container mx-auto">
        <div class="flex flex-col gap-2">
            <h1 class="text-4xl font-semibold">All Notes</h1>
            <p class="text-muted-foreground">All {{ $notes->count() }} of your notes are stored below.</p>
        </div>

        <div class="grid grid-cols-4 gap-4">
            {{-- new note --}}
            {{-- <a href='#' class="group/new-card bg-accent/30 px-6 py-5 rounded-lg flex justify-center items-center gap-4 cursor-default hover:bg-accent/50 transition-colors relative border border-dashed [&_svg]:size-5 [&_svg]:text-muted-foreground [&_svg]:group-hover/new-card:text-foreground">
                <x-icons.plus />
            </a> --}}
            {{-- users notes --}}
            @foreach ($notes as $note)
                <x-note.note-card :note="$note" />
            @endforeach
            
            @if ($notes->isEmpty())
                <p>No notes yet.</p>
            @endif
        </div>
    </div>
</x-layout.app-shell>