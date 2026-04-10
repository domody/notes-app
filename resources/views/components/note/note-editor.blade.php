@props(['note'])

<div class="flex-1 flex flex-col gap-4">
    <input
        id="note-title"
        type="text"
        value="{{ $note->title }}"
        placeholder="Untitled"
        class="text-2xl font-semibold bg-transparent outline-none w-full placeholder:text-muted-foreground/50"
    />
    <textarea
        id="note-body"
        placeholder="Start writing..."
        class="flex-1 w-full bg-transparent outline-none resize-none text-muted-foreground placeholder:text-muted-foreground/50"
    >{{ $note->body }}</textarea>
</div>

<script>
    (function () {
        const titleInput = document.getElementById('note-title');
        const bodyInput = document.getElementById('note-body');
        const noteId = @json($note->id);
        let debounceTimer = null;

        function saveNote() {
            fetch(`/notes/${noteId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    title: titleInput.value,
                    body: bodyInput.value,
                }),
            });
        }

        function debounceSave() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(saveNote, 1500);
        }

        titleInput.addEventListener('input', debounceSave);
        bodyInput.addEventListener('input', debounceSave);
    })();
</script>
