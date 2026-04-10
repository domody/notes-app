<x-layout.app-shell>
    <div class="flex-1 w-full min-h-screen flex flex-col py-16 gap-4 px-16">
        <div class="flex flex-col gap-2">
            <div class="w-full flex items-center justify-between">
                <a href="/" class="text-xs text-muted-foreground hover:text-foreground transition-colors flex gap-0.5 items-center">
                    <x-icons.chevron-left class="size-3.5" />
                    Back to all notes
                </a>
                <p class="text-muted-foreground text-sm">{{ $note->updated_at }}</p>
            </div>
            <h1 class="text-2xl font-semibold">{{ $note->title }}</h1>
        </div>
        <p class="whitespace-pre-wrap text-muted-foreground">
            {{ $note->body }}
        </p>
    </div>
</x-layout.app-shell>