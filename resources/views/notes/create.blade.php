<x-layout.app-shell>
    <x-note.note-editor-toolbar :note="null" />
    <div class="flex-1 w-full min-h-screen flex flex-col py-8 gap-4 px-16">
        <div class="flex flex-col gap-2">
            <div class="w-full flex items-center justify-between">
                <a href="{{ route('home') }}" class="text-xs text-muted-foreground hover:text-foreground transition-colors flex gap-0.5 items-center">
                    <x-icons.chevron-left class="size-3.5" />
                    Back to all notes
                </a>
                <p id="save-status" class="text-muted-foreground text-sm"></p>
            </div>
        </div>
        <x-note.note-editor />
    </div>
</x-layout.app-shell>