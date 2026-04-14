@props(['note' => null])

<div class="h-14 border-b px-3 w-full flex items-center justify-end gap-2">
    @if ($note)
        <x-ui.button id="edit-tags-btn" size="" variant="outline" aria-expanded="false">
            <x-icons.tag />
            Edit tags
        </x-ui.button>
        <form action="{{ route('notes.destroy', $note) }}" method="POST">
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" size="icon" variant="destructive" onclick="return confirm('Are you sure you want to delete this note?')">
                <x-icons.trash />
            </x-ui.button>
        </form>
    @endif
</div>