<div class="w-96 h-screen border-r flex flex-col max-md:hidden">
    <x-note.note-panel-toolbar />
    <div class="w-full flex-1 overflow-y-auto p-4 flex flex-col items-start justify-start gap-4">
        <h1 class="text-lg font-bold">
            All Notes
        </h1>
        @foreach ($notes as $note)
        <x-note.note-card :note="$note" />
        @endforeach
        
        @if ($notes->isEmpty())
        <p>No notes yet.</p>
        @endif

        <p id="no-search-results" class="hidden text-sm text-muted-foreground">No notes match your search.</p>
    </div>
</div>