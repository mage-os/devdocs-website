import ClipboardJS from 'clipboard/dist/clipboard';

const copyIcon = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h1"/>
</svg>`;

const samples = [];
for (const code of document.querySelectorAll('#main-content pre > code:first-child')) {
    const language = (code.dataset.lang?.split(' ')[0] || code.className.match(/\blanguage-([\w-]+)/)?.[1])?.toLowerCase();
    if (language && !['text', 'plain', 'plaintext'].includes(language) && !code.querySelector('span')) {
        samples.push({ code, language });
    }

    const pre = code.parentElement;
    const wrapper = document.createElement('div');
    wrapper.className = 'code-block-wrapper';

    const header = document.createElement('div');
    header.className = 'code-header';
    const label = document.createElement('span');
    label.textContent = language || 'Code';
    header.append(label);

    const wrap = document.createElement('button');
    wrap.className = 'wrap-code';
    wrap.textContent = 'Wrap';
    wrap.setAttribute('aria-pressed', 'false');
    wrap.addEventListener('click', () => {
        wrap.setAttribute('aria-pressed', pre.classList.toggle('wrapped'));
    });
    header.append(wrap);

    const button = document.createElement('button');
    button.className = 'copyBtn';
    button.setAttribute('aria-live', 'polite');
    button.innerHTML = copyIcon + 'Copy';
    header.append(button);

    pre.before(wrapper);
    wrapper.append(header, pre);
}

if (samples.length) {
    // Keep inline code and server-highlighted samples intact.
    window.Prism = { manual: true };
    import('./highlight.js').then(({ highlight }) => {
        for (const { code, language } of samples) {
            // Torchlight's plain fallback wraps each line in a div without newline characters.
            const source = code.classList.contains('torchlight')
                ? Array.from(code.children, line => line.textContent).join('\n')
                : code.textContent;
            const html = highlight(source, language);
            if (html !== null) code.innerHTML = html;
        }
    });
}

const clipboard = new ClipboardJS('.copyBtn', {
    target: button => button.closest('.code-block-wrapper').querySelector('code'),
});

clipboard.on('success', ({ trigger, clearSelection }) => {
    clearSelection();
    trigger.textContent = 'Copied!';
    setTimeout(() => { trigger.innerHTML = copyIcon + 'Copy'; }, 1500);
});
