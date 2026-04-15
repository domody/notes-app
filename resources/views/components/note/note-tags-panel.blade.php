@props(['note', 'allTags'])

<div id="tags-panel" class="hidden border-b bg-muted/30 px-6 py-4">
    {{-- Active tags --}}
    <div class="mb-3">
        <p class="text-xs font-medium text-muted-foreground mb-2">Current tags</p>
        <div id="active-tags-zone" class="flex flex-wrap gap-1.5 min-h-[28px]">
            {{-- Rendered by JS --}}
        </div>
    </div>

    {{-- Divider --}}
    <div class="border-t my-3"></div>

    {{-- Search --}}
    <div class="mb-2">
        <input
            id="tag-search"
            type="text"
            placeholder="Search tags..."
            class="h-8 w-full min-w-0 rounded-lg border border-input bg-transparent px-2.5 py-1 text-sm transition-colors outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 dark:bg-input/30"
        />
    </div>

    {{-- Available tags list --}}
    <div id="available-tags-list" class="max-h-[180px] overflow-y-auto flex flex-col gap-0.5 mb-3">
        {{-- Rendered by JS --}}
    </div>

    {{-- Create new tag (collapsed) --}}
    <div class="border-t pt-3">
        <button id="new-tag-toggle" type="button" class="text-sm text-muted-foreground hover:text-foreground transition-colors flex items-center gap-1">
            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            New tag
        </button>
        <div id="new-tag-form" class="hidden mt-3 flex flex-col gap-3">
            <input
                id="new-tag-name"
                type="text"
                placeholder="Tag name"
                class="h-8 w-full min-w-0 rounded-lg border border-input bg-transparent px-2.5 py-1 text-sm transition-colors outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 dark:bg-input/30"
            />
            <div>
                <p class="text-xs text-muted-foreground mb-1.5">Color</p>
                <div id="color-picker" class="flex flex-wrap gap-1.5">
                    <button type="button" data-color="red" class="color-dot size-5 rounded-full bg-red-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="orange" class="color-dot size-5 rounded-full bg-orange-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="amber" class="color-dot size-5 rounded-full bg-amber-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="yellow" class="color-dot size-5 rounded-full bg-yellow-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="lime" class="color-dot size-5 rounded-full bg-lime-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="green" class="color-dot size-5 rounded-full bg-green-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="emerald" class="color-dot size-5 rounded-full bg-emerald-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="teal" class="color-dot size-5 rounded-full bg-teal-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="cyan" class="color-dot size-5 rounded-full bg-cyan-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="sky" class="color-dot size-5 rounded-full bg-sky-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="blue" class="color-dot size-5 rounded-full bg-blue-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="indigo" class="color-dot size-5 rounded-full bg-indigo-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="violet" class="color-dot size-5 rounded-full bg-violet-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="purple" class="color-dot size-5 rounded-full bg-purple-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="fuchsia" class="color-dot size-5 rounded-full bg-fuchsia-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="pink" class="color-dot size-5 rounded-full bg-pink-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="rose" class="color-dot size-5 rounded-full bg-rose-500 transition-all hover:scale-110"></button>
                    <button type="button" data-color="neutral" class="color-dot size-5 rounded-full bg-neutral-500 transition-all hover:scale-110"></button>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button id="create-tag-btn" type="button" class="inline-flex items-center justify-center rounded-lg border border-transparent bg-primary text-primary-foreground text-sm font-medium h-8 px-2.5 hover:bg-primary/80 transition-all disabled:opacity-50 disabled:pointer-events-none">
                    Create tag
                </button>
                <span id="create-tag-error" class="text-xs text-destructive hidden"></span>
            </div>
        </div>
    </div>

    {{-- Done button --}}
    <div class="border-t mt-3 pt-3 flex justify-end">
        <button id="tags-done-btn" type="button" class="inline-flex items-center justify-center rounded-lg border border-input bg-background text-sm font-medium h-8 px-3 hover:bg-muted transition-all dark:border-input dark:bg-input/30 dark:hover:bg-input/50">
            Done
        </button>
    </div>
</div>

<script>
(function () {
    const noteId = @json($note->id);
    let activeTags = @json($note->tags);
    let allTags = @json($allTags);
    let isDirty = false;
    let selectedColor = null;

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const panel = document.getElementById('tags-panel');
    const toggleBtn = document.getElementById('edit-tags-btn');
    const activeZone = document.getElementById('active-tags-zone');
    const searchInput = document.getElementById('tag-search');
    const tagList = document.getElementById('available-tags-list');
    const newTagToggle = document.getElementById('new-tag-toggle');
    const newTagForm = document.getElementById('new-tag-form');
    const newTagName = document.getElementById('new-tag-name');
    const createTagBtn = document.getElementById('create-tag-btn');
    const createTagError = document.getElementById('create-tag-error');
    const doneBtn = document.getElementById('tags-done-btn');
    const saveStatus = document.getElementById('save-status');

    const colorMap = {
        red: 'bg-red-500 text-red-800 dark:bg-red-700 dark:text-red-200',
        orange: 'bg-orange-500 text-orange-800 dark:bg-orange-700 dark:text-orange-200',
        amber: 'bg-amber-500 text-amber-800 dark:bg-amber-700 dark:text-amber-200',
        yellow: 'bg-yellow-500 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200',
        lime: 'bg-lime-500 text-lime-800 dark:bg-lime-700 dark:text-lime-200',
        green: 'bg-green-500 text-green-800 dark:bg-green-700 dark:text-green-200',
        emerald: 'bg-emerald-500 text-emerald-800 dark:bg-emerald-700 dark:text-emerald-200',
        teal: 'bg-teal-500 text-teal-800 dark:bg-teal-700 dark:text-teal-200',
        cyan: 'bg-cyan-500 text-cyan-800 dark:bg-cyan-700 dark:text-cyan-200',
        sky: 'bg-sky-500 text-sky-800 dark:bg-sky-700 dark:text-sky-200',
        blue: 'bg-blue-500 text-blue-800 dark:bg-blue-700 dark:text-blue-200',
        indigo: 'bg-indigo-500 text-indigo-800 dark:bg-indigo-700 dark:text-indigo-200',
        violet: 'bg-violet-500 text-violet-800 dark:bg-violet-700 dark:text-violet-200',
        purple: 'bg-purple-500 text-purple-800 dark:bg-purple-700 dark:text-purple-200',
        fuchsia: 'bg-fuchsia-500 text-fuchsia-800 dark:bg-fuchsia-700 dark:text-fuchsia-200',
        pink: 'bg-pink-500 text-pink-800 dark:bg-pink-700 dark:text-pink-200',
        rose: 'bg-rose-500 text-rose-800 dark:bg-rose-700 dark:text-rose-200',
        neutral: 'bg-neutral-500 text-neutral-800 dark:bg-neutral-700 dark:text-neutral-200',
    };

    function isActive(tagId) {
        return activeTags.some(t => t.id === tagId);
    }

    function renderActiveTags() {
        if (activeTags.length === 0) {
            activeZone.innerHTML = '<p class="text-xs text-muted-foreground/60 italic">No tags yet</p>';
            return;
        }
        activeZone.innerHTML = activeTags.map(tag => {
            const classes = colorMap[tag.color] || 'bg-secondary text-foreground';
            return `<span class="inline-flex items-center gap-1 text-xs px-1.5 py-0.5 rounded ${classes}">
                ${escapeHtml(tag.name)}
                <button type="button" data-remove-tag="${tag.id}" class="hover:opacity-70 ml-0.5 leading-none">&times;</button>
            </span>`;
        }).join('');
    }

    function renderAvailableTags(filter) {
        const filtered = allTags.filter(tag => {
            if (filter && !tag.name.toLowerCase().includes(filter.toLowerCase())) return false;
            return true;
        });

        if (filtered.length === 0) {
            tagList.innerHTML = '<p class="text-xs text-muted-foreground/60 italic py-1">No tags found</p>';
            return;
        }

        tagList.innerHTML = filtered.map(tag => {
            const active = isActive(tag.id);
            const classes = colorMap[tag.color] || 'bg-secondary text-foreground';
            return `<div class="flex items-center justify-between py-1 px-1 rounded hover:bg-muted/50 ${active ? 'opacity-50' : ''}">
                <span class="inline-flex items-center gap-1.5 text-xs px-1.5 py-0.5 rounded ${classes}">
                    ${escapeHtml(tag.name)}
                </span>
                ${active
                    ? '<span class="text-xs text-muted-foreground px-1">added</span>'
                    : `<button type="button" data-add-tag="${tag.id}" class="text-muted-foreground hover:text-foreground transition-colors px-1">
                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                       </button>`
                }
            </div>`;
        }).join('');
    }

    function addTag(tagId) {
        const tag = allTags.find(t => t.id === tagId);
        if (!tag || isActive(tagId)) return;
        activeTags.push(tag);
        isDirty = true;
        renderActiveTags();
        renderAvailableTags(searchInput.value);
    }

    function removeTag(tagId) {
        activeTags = activeTags.filter(t => t.id !== tagId);
        isDirty = true;
        renderActiveTags();
        renderAvailableTags(searchInput.value);
    }

    function openPanel() {
        panel.classList.remove('hidden');
        toggleBtn.setAttribute('aria-expanded', 'true');
        renderActiveTags();
        renderAvailableTags('');
        searchInput.value = '';
        searchInput.focus();
    }

    async function closePanel() {
        if (isDirty) {
            await syncTags();
        }
        panel.classList.add('hidden');
        toggleBtn.setAttribute('aria-expanded', 'false');

        newTagForm.classList.add('hidden');
        createTagError.classList.add('hidden');
        selectedColor = null;
        document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('ring-2', 'ring-offset-1', 'ring-foreground'));
    }

    async function syncTags() {
        try {
            const response = await fetch(`/notes/${noteId}/tags`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ tag_ids: activeTags.map(t => t.id) }),
            });

            if (!response.ok) throw new Error('Sync failed');

            isDirty = false;
            if (saveStatus) {
                const prev = saveStatus.textContent;
                saveStatus.textContent = 'Tags saved';
                setTimeout(() => {
                    if (saveStatus.textContent === 'Tags saved') {
                        saveStatus.textContent = prev;
                    }
                }, 2000);
            }
        } catch (e) {
            console.error('Tag sync error:', e);
        }
    }

    async function createTag() {
        const name = newTagName.value.trim();
        if (!name) return;
        if (!selectedColor) {
            createTagError.textContent = 'Please select a color';
            createTagError.classList.remove('hidden');
            return;
        }

        createTagBtn.disabled = true;
        createTagError.classList.add('hidden');

        try {
            const response = await fetch('/tags', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ name, color: selectedColor }),
            });

            if (!response.ok) {
                const data = await response.json();
                const msg = data.errors?.name?.[0] || data.message || 'Failed to create tag';
                createTagError.textContent = msg;
                createTagError.classList.remove('hidden');
                return;
            }

            const tag = await response.json();
            allTags.push(tag);
            allTags.sort((a, b) => a.name.localeCompare(b.name));
            addTag(tag.id);

            newTagName.value = '';
            selectedColor = null;
            document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('ring-2', 'ring-offset-1', 'ring-foreground'));
            newTagForm.classList.add('hidden');
        } catch (e) {
            console.error('Create tag error:', e);
            createTagError.textContent = 'Failed to create tag';
            createTagError.classList.remove('hidden');
        } finally {
            createTagBtn.disabled = false;
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    toggleBtn.addEventListener('click', () => {
        if (panel.classList.contains('hidden')) {
            openPanel();
        } else {
            closePanel();
        }
    });

    doneBtn.addEventListener('click', () => closePanel());

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.classList.contains('hidden')) {
            closePanel();
        }
    });

    searchInput.addEventListener('input', () => {
        renderAvailableTags(searchInput.value);
    });

    activeZone.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-tag]');
        if (btn) removeTag(parseInt(btn.dataset.removeTag));
    });

    tagList.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-add-tag]');
        if (btn) addTag(parseInt(btn.dataset.addTag));
    });

    newTagToggle.addEventListener('click', () => {
        newTagForm.classList.toggle('hidden');
        if (!newTagForm.classList.contains('hidden')) {
            newTagName.focus();
        }
    });

    document.getElementById('color-picker').addEventListener('click', (e) => {
        const dot = e.target.closest('[data-color]');
        if (!dot) return;
        document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('ring-2', 'ring-offset-1', 'ring-foreground'));
        dot.classList.add('ring-2', 'ring-offset-1', 'ring-foreground');
        selectedColor = dot.dataset.color;
        createTagError.classList.add('hidden');
    });

    createTagBtn.addEventListener('click', createTag);

    window.addEventListener('beforeunload', () => {
        if (isDirty) {
            fetch(`/notes/${noteId}/tags`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ tag_ids: activeTags.map(t => t.id) }),
                keepalive: true,
            });
        }
    });
})();
</script>
