@props(['note' => null])

<div class="h-14 border-b px-3 w-full flex items-center justify-end gap-2">
    @if ($note)
        <x-ui.button size="" variant="outline">
            <x-icons.tag />
            Edit tags
        </x-ui.button>
        <x-ui.button size="icon" variant="destructive">
            <x-icons.trash />
        </x-ui.button>
    @endif
</div>