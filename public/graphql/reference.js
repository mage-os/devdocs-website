const detail = document.querySelector('#detail');
const search = document.querySelector('#search');
const results = document.querySelector('#results');
const matches = document.querySelector('#matches');

function element(tag, text, className) {
    const node = document.createElement(tag);
    if (text) node.textContent = text;
    if (className) node.className = className;
    return node;
}

function link(name, target = name) {
    const anchor = element('a', name);
    anchor.href = '#' + target;
    return anchor;
}

function typeLink(type) {
    return link(type, type.replace(/[\[\]!]/g, ''));
}

function fieldList(title, fields) {
    const section = element('section');
    section.append(element('h3', title));
    for (const field of fields) {
        const row = element('article');
        const signature = element('code', field.name);
        if (field.type) signature.append(': ', typeLink(field.type));
        if (field.defaultValue !== undefined) signature.append(' = ' + field.defaultValue);
        row.append(signature);
        describe(row, field);
        if (field.args?.length) row.append(fieldList('Arguments', field.args));
        section.append(row);
    }
    return section;
}

function describe(parent, item) {
    if (item.deprecated) parent.append(element('p', 'Deprecated · ' + item.deprecated, 'deprecated'));
    if (!item.description) return;
    const description = element('p');
    // Descriptions come from modules. Only render their inline code spans.
    for (const part of item.description.split(/(`[^`]+`)/)) {
        description.append(part.startsWith('`') && part.endsWith('`')
            ? element('code', part.slice(1, -1)) : part);
    }
    parent.append(description);
}

function related(title, names) {
    const section = element('section');
    section.append(element('h3', title));
    for (const name of names) section.append(link(name));
    return section;
}

function browse(schema) {
    const types = new Map(schema.types.map(type => [type.name, type]));
    const groups = [
        ['Queries', types.get(schema.query).fields, schema.query],
        ['Mutations', types.get(schema.mutation).fields, schema.mutation],
        ['Types', schema.types],
    ];
    const entries = new Map();
    for (const [label, items, root] of groups) {
        for (const item of items) {
            const id = root ? root + '.' + item.name : item.name;
            entries.set(id, { label, item, root, anchor: link(item.name, id) });
        }
    }

    function filter() {
        const term = search.value.trim().toLowerCase();
        const sections = new Map();
        let count = 0;
        for (const [id, { label, anchor }] of entries) {
            if (!id.toLowerCase().includes(term)) continue;
            if (!sections.has(label)) {
                const group = element('div');
                group.append(element('h2', label));
                sections.set(label, group);
            }
            sections.get(label).append(anchor);
            count++;
        }
        results.replaceChildren(...sections.values());
        matches.textContent = count === 0 ? 'No matches. Try another name.'
            : count === 1 ? '1 result' : count + ' results';
    }

    function show(event) {
        const id = location.hash.slice(1) || schema.query + '.products';
        const selected = entries.get(id);
        document.title = 'GraphQL reference · Mage-OS DevDocs';
        detail.replaceChildren();
        for (const { anchor } of entries.values()) anchor.removeAttribute('aria-current');
        if (!selected) {
            detail.append(element('h2', 'Unknown operation or type'), link('Browse queries', schema.query));
            return;
        }

        const { item, root, anchor } = selected;
        anchor.setAttribute('aria-current', 'page');
        if (results.contains(anchor)) {
            const bounds = results.getBoundingClientRect();
            const row = anchor.getBoundingClientRect();
            if (row.top < bounds.top || row.bottom > bounds.bottom) {
                results.scrollTop += row.top - bounds.top - (bounds.height - row.height) / 2;
            }
        }
        const kind = root || item.kind.toLowerCase().replace('_', ' ');
        const title = element('h2', item.name);
        const label = element('div', '', 'kind');
        if (root) label.append(link(root));
        else label.textContent = kind;
        detail.append(label, title);
        document.title = item.name + ' · GraphQL reference · Mage-OS';
        describe(detail, item);
        if (root) {
            const result = element('p', 'Returns ', 'return');
            result.append(typeLink(item.type));
            detail.append(result);
            if (item.args) detail.append(fieldList('Arguments', item.args));
        } else {
            if (item.interfaces) detail.append(related('Implements', item.interfaces));
            if (item.possibleTypes) detail.append(related('Possible types', item.possibleTypes));
            if (id === schema.query || id === schema.mutation) {
                const section = element('section');
                for (const field of item.fields) section.append(link(field.name, id + '.' + field.name));
                detail.append(section);
            } else if (item.fields.length) {
                detail.append(fieldList(item.kind === 'ENUM' ? 'Values' : 'Fields', item.fields));
            }
        }
        if (event) {
            detail.focus({ preventScroll: true });
            if (matchMedia('(max-width: 48rem)').matches) detail.scrollIntoView();
            else window.scrollTo(0, 0);
        }
    }

    document.querySelector('#version').textContent = 'Mage-OS ' + schema.version + ' · Default schema';
    search.disabled = false;
    search.addEventListener('input', filter);
    search.addEventListener('keydown', event => {
        if (event.key !== 'Enter') return;
        const first = results.querySelector('a');
        if (first?.hash === location.hash) show(event);
        else first?.click();
    });
    window.addEventListener('hashchange', show);
    filter();
    show();
}

try {
    const response = await fetch('schema.json');
    if (!response.ok) throw new Error('Missing schema');
    browse(await response.json());
} catch {
    matches.textContent = 'The schema could not be loaded. Reload the page to try again.';
}
