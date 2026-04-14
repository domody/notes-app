@props(['note' => null])

<div class="flex-1 flex flex-col gap-4">
    <input
        id="note-title"
        type="text"
        value="{{ $note?->title ?? '' }}"
        placeholder="Untitled"
        class="text-2xl font-semibold bg-transparent outline-none w-full placeholder:text-muted-foreground/50"
    />
    <textarea
        id="note-body"
        placeholder="Start writing..."
        class="flex-1 w-full bg-transparent outline-none resize-none text-muted-foreground placeholder:text-muted-foreground/50"
    >{{ $note?->body ?? '' }}</textarea>
</div>

<script>
    (function () {
        const titleInput = document.getElementById('note-title');
        const bodyInput = document.getElementById('note-body');
        const saveStatus = document.getElementById('save-status');

        let noteId = @json($note?->id);
        let debounceTimer = null;
        let isSaving = false;
        let isDirty = false;

        function hasContent() {
            return titleInput.value.trim() !== '' || bodyInput.value.trim() !== '';
        }

        async function createNote() {
            console.log('Title', titleInput.value)
            console.log('Body', bodyInput.value)

            const response = await fetch('/notes', {
                method: 'POST',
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

            if (!response.ok) {
                const text = await response.text();
                console.error('Create failed:', response.status, text);
                throw new Error('Create failed');
            }

            const data = await response.json();
            noteId = data.id;
            history.replaceState(null, '', `/notes/${noteId}`);
            return data;
        }

        async function updateNote() {
            const response = await fetch(`/notes/${noteId}`, {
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

            if (!response.ok) throw new Error('Update failed');

            return await response.json();
        }

        async function saveNote() {
            if (isSaving) return;
            if (!hasContent()) return;

            isSaving = true;

            try {
                const data = noteId === null ? await createNote() : await updateNote();
                saveStatus.textContent = `Last saved ${data.updated_at}`;
                isDirty = false;
            } catch (e) {
                console.error('Save error:', e);
                saveStatus.textContent = 'Failed to save';
            } finally {
                isSaving = false;
            }
        }

        function debounceSave() {
            if (!hasContent()) return;

            isDirty = true;
            clearTimeout(debounceTimer);
            saveStatus.textContent = 'Saving...';
            debounceTimer = setTimeout(saveNote, 1500);
        }

        window.addEventListener('beforeunload', function () {
            if (!isDirty || !hasContent()) return;

            const url = noteId === null ? '/notes' : `/notes/${noteId}`;
            const method = noteId === null ? 'POST' : 'PATCH';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    title: titleInput.value,
                    body: bodyInput.value,
                }),
                keepalive: true,
            });
        });

        titleInput.addEventListener('input', debounceSave);
        bodyInput.addEventListener('input', debounceSave);
    })();
</script>
