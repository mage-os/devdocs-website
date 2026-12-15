import assert from 'node:assert/strict';
import { describe, test } from 'node:test';

const base = process.env.DEVDOCS_URL;

describe('guide layout', { skip: !base && 'Set DEVDOCS_URL to a running website' }, () => {
    async function guide(path, status = 200) {
        const response = await fetch(new URL(path, base));
        assert.equal(response.status, status);
        return response.text();
    }

    test('the default and explicit guide have one active link and matching page actions', async () => {
        for (const path of ['/docs/main', '/docs/main/installation-guide', '/docs/main/plugins']) {
            const html = await guide(path);
            const slug = path === '/docs/main' ? 'installation-guide' : path.split('/').pop();
            const active = [...html.matchAll(/<a href="([^"]+)"\s+aria-current="page"/g)];
            assert.deepEqual(active.map(match => match[1]), ['/docs/main/' + slug]);
            assert.ok(html.includes('href="/docs/main/' + slug + '.md"'));
            assert.ok(html.includes('href="https://github.com/mage-os/devdocs/edit/main/' + slug + '.md"'));
        }
    });

    test('the separate outline targets unique headings, including nested sections', async () => {
        const html = await guide('/docs/main');
        const ids = [...html.matchAll(/\sid="([^"]+)"/g)].map(match => match[1]);
        assert.equal(new Set(ids).size, ids.length);
        assert.equal(html.match(/<h1\b/g)?.length, 1);
        assert.equal(html.match(/class="table-of-contents"/g)?.length, 1);

        const outline = html.match(/<nav [^>]*aria-label="On this page"[\s\S]*?<\/nav>/)?.[0];
        const article = html.match(/<article\b[\s\S]*?<\/article>/)?.[0];
        assert.ok(outline && article);
        assert.doesNotMatch(article, /<h1\b|class="table-of-contents"/);
        const targets = [...outline.matchAll(/href="#([^"]+)"/g)].map(match => decodeURIComponent(match[1]));
        const headings = [...article.matchAll(/<h[23] id="([^"]+)"/g)].map(match => match[1]);
        assert.match(article, /<h3 id="content-/);
        assert.deepEqual(targets, headings);
    });

    test('a missing page keeps navigation without claiming a guide or source', async () => {
        const html = await guide('/docs/main/this-page-does-not-exist', 404);
        assert.match(html, /id="docs-menu"/);
        assert.match(html, /<h1>Page not found/);
        assert.doesNotMatch(html, /aria-current="page"|class="guide-actions"|class="guide-outline"/);
    });

    test('each topic has its own illustration and the footer links back to the docs', async () => {
        const home = await guide('/docs/main');
        const menu = home.match(/<nav id="docs-menu"[\s\S]*?<\/nav>/)[0];
        const groups = [...menu.matchAll(/<details\b[\s\S]*?<a href="([^"]+)"/g)];
        assert.ok(groups.length > 0);
        const illustrations = new Set();
        for (const [, path] of groups) {
            const html = await guide(path);
            assert.doesNotMatch(html, /community-note|awaiting human review/);
            const art = html.match(/<svg class="guide-art" data-illustration="([^"]+)"/);
            assert.ok(art, path);
            assert.ok(!illustrations.has(art[1]), path + ' repeats the ' + art[1] + ' illustration');
            illustrations.add(art[1]);
        }
        const footer = home.match(/<footer\b[\s\S]*?<\/footer>/)[0];
        assert.match(footer, /href="\/docs\/main\/contributing-to-mage-os"/);
        assert.match(footer, /href="\/graphql\/index\.html"/);
        assert.match(footer, /href="#top"/);
    });
});
