@props(['note'])

<a href='/notes/{{ $note->id }}' class="group/note-card bg-accent/30 px-6 py-5 rounded-lg flex flex-col gap-4 cursor-default hover:bg-accent/50 transition-colors relative">
    {{-- edit button --}}
    <button class="rounded-md hover:bg-muted text-foreground text-sm flex items-center justify-center transition-colors size-7 absolute top-4 right-4 [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4 [&_svg]:pointer-events-none shrink-0">
        <x-icons.ellipsis />
    </button>

    {{-- title & desc --}}
    <div class="flex flex-col w-full">
        <h2 class="group-hover/note-card:underline text-lg font-semibold line-clamp-1 max-w-3/4">{{ $note->title }}</h2>
        <p class="text-xs text-muted-foreground mb-3">
            {{ $note->updated_at->diffForHumans() }}
        </p>
        <p class="line-clamp-2 text-sm text-muted-foreground">{{$note->body}}</p>             
    </div>
    <div class="flex justify-between items-start w-full  mt-auto">
        <div class="flex-1 flex flex-wrap gap-2">
            @foreach ($note->tags as $tag)
            <x-tag.tag-badge :tag="$tag" />
            @endforeach
        </div>
    </div>
</a>