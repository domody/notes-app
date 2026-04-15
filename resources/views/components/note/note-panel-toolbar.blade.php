<div class="h-14 border-b px-3 w-full flex items-center justify-between gap-2">
    {{-- <div class="h-8 rounded-lg border flex-1"></div> --}}
    <x-ui.text-input id="note-search" class="flex-1" placeholder="Search notes..." />
    <x-ui.button size="icon" href="/notes/create">
        <x-icons.plus />
    </x-ui.button>
</div>

<script>
    (function () {
        const searchInput = document.getElementById('note-search');
        if (!searchInput) return;

        const noResults = document.getElementById('no-search-results');

        searchInput.addEventListener('input', function () {
            const query = searchInput.value.trim().toLowerCase();
            const cards = document.querySelectorAll('a[data-title]');
            let visibleCount = 0;

            cards.forEach(function (card) {
                const title = card.dataset.title || '';
                const body = card.dataset.body || '';
                const matches = query === '' || title.includes(query) || body.includes(query);
                card.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });

            if (noResults) {
                console.log('None')
                noResults.classList.toggle('hidden', query === '' || visibleCount > 0);
            }
        });
    })();
</script>