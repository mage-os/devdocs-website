import docsearch from '@docsearch/js';

const dialog = document.querySelector('#guide-search');

if (dialog) {
    enableGuideSearch(dialog);
} else if (document.getElementById('docsearch')) {
    docsearch({
        container: '#docsearch',
        appId: algolia_app_id,
        apiKey: algolia_search_key,
        indexName: 'devmage-os',
        translations: { button: { buttonText: 'Search documentation', buttonAriaLabel: 'Search documentation' } },
    });
}

// Use the existing navigation when this installation has no hosted search index.
function enableGuideSearch(dialog) {
    const input = dialog.querySelector('input');
    const results = dialog.querySelector('[aria-live]');
    const guides = [...document.querySelectorAll('#docs-menu a')];

    function search() {
        const terms = input.value.toLowerCase().trim().split(/\s+/);
        const matches = guides.filter(guide => terms.every(term => guide.textContent.toLowerCase().includes(term)));
        const visible = input.value.trim() ? matches : matches.slice(0, 7);
        results.replaceChildren(...visible.map(guide => {
            const link = document.createElement('a');
            link.href = guide.href;
            link.textContent = guide.textContent.trim();
            return link;
        }));
        if (!matches.length) {
            const empty = document.createElement('p');
            empty.textContent = 'No matching guides. Try another keyword.';
            results.append(empty);
        }
    }

    function open() {
        input.value = '';
        search();
        dialog.showModal();
    }

    document.querySelector('#docsearch > button').addEventListener('click', open);
    document.addEventListener('keydown', event => {
        if (dialog.open || event.target.closest('input, textarea, [contenteditable]')) return;
        if (event.key === '/' || ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k')) {
            event.preventDefault();
            open();
        }
    });
    input.addEventListener('input', search);
    input.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            results.querySelector('a')?.click();
        }
    });
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
}
