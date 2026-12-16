// Keep the current guide in view without scrolling the article on initial load.
const menu = document.getElementById('docs-menu');
const currentGuide = menu.querySelector('[aria-current="page"]');

if (currentGuide) {
    const revealGuide = () => {
        if (currentGuide.offsetTop + currentGuide.offsetHeight * 2 > menu.clientHeight) {
            menu.scrollTop = currentGuide.offsetTop - menu.clientHeight / 3;
        }
    };
    new ResizeObserver(revealGuide).observe(menu);
}

for (const label of document.querySelectorAll('.docs_main blockquote > p:first-child > strong:first-child')) {
    if (label.textContent === 'Warning') label.closest('blockquote').classList.add('warning');
}

for (const link of document.querySelectorAll('.heading-permalink')) {
    const title = link.parentElement.textContent.trim();
    link.parentElement.setAttribute('aria-label', title);
    link.setAttribute('aria-label', 'Link to ' + title);
}

// Only add a tab stop when a keyboard user needs to scroll horizontally.
const horizontalScroll = new ResizeObserver(entries => {
    for (const { target } of entries) {
        if (target.scrollWidth > target.clientWidth) {
            target.tabIndex = 0;
        } else {
            target.removeAttribute('tabindex');
        }
    }
});
document.querySelectorAll('.docs_main pre, .table-wrapper').forEach(element => horizontalScroll.observe(element));

// Wait until the reader can see the flow, even if a sliver was visible on page load.
const diagrams = document.querySelectorAll('.guide-diagram');
if (diagrams.length && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const threshold = 0.5;
    const reveal = new IntersectionObserver(entries => {
        for (const { target, intersectionRatio } of entries) {
            if (intersectionRatio < threshold) continue;
            target.classList.add('in-view');
            reveal.unobserve(target);
        }
    }, { threshold });
    diagrams.forEach(diagram => reveal.observe(diagram));
}

const links = [...document.querySelectorAll('.guide-outline .table-of-contents a')];
const sections = links.map(link => ({
    link,
    heading: document.getElementById(decodeURIComponent(link.hash.slice(1))),
})).filter(section => section.heading);

if (sections.length) {
    let current;
    const toolbar = document.querySelector('.docs-toolbar');
    const outline = document.querySelector('.guide-outline');

    // Keep long guides scannable while preserving every generated subsection link.
    outline.querySelectorAll('.table-of-contents > li > ul').forEach((list, index) => {
        const toggle = document.createElement('button');
        list.id = 'subsections-' + index;
        toggle.setAttribute('aria-controls', list.id);
        toggle.setAttribute('aria-label', 'Subsections of ' + list.previousElementSibling.textContent);
        toggle.setAttribute('aria-expanded', 'false');
        toggle.addEventListener('click', () => {
            toggle.setAttribute('aria-expanded', toggle.getAttribute('aria-expanded') !== 'true');
        });
        list.before(toggle);
    });

    function updateSection() {
        const top = toolbar.offsetHeight + 32;
        const { link } = sections.findLast(({ heading }) => heading.getBoundingClientRect().top <= top) ?? sections[0];
        if (link === current) return;

        current?.removeAttribute('aria-current');
        link.setAttribute('aria-current', 'location');
        current = link;
        link.closest('ul[id]')?.previousElementSibling.setAttribute('aria-expanded', 'true');

        if (outline.scrollHeight > outline.clientHeight) {
            const position = link.getBoundingClientRect().top - outline.getBoundingClientRect().top;
            if (position < 0 || position + link.offsetHeight > outline.clientHeight) {
                outline.scrollTop += position - outline.clientHeight / 3;
            }
        }
    }

    // The top edge marks the reading position just below the sticky toolbar.
    const observer = new IntersectionObserver(updateSection, {
        rootMargin: `-${toolbar.offsetHeight + 32}px 0px 0px`,
        threshold: [0, 1],
    });
    sections.forEach(({ heading }) => observer.observe(heading));
    window.addEventListener('hashchange', updateSection);
    updateSection();
}
