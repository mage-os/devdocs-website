import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { readFile } from 'node:fs/promises';
import { describe, test } from 'node:test';

const base = process.env.DEVDOCS_URL;
const search = '/.well-known/search';
const card = '/.well-known/mcp/server-card.json';
const tool = 'search_mage_os_docs';

test('robots retains crawler access and declares permitted uses', async () => {
    const robots = await readFile(new URL('../public/robots.txt', import.meta.url), 'utf8');
    assert.match(robots, /^Sitemap: https:\/\/devdocs\.mage-os\.org\/sitemap\.xml$/m);
    assert.match(robots, /^User-agent: \*\nContent-Signal: search=yes, ai-input=yes, ai-train=yes\nDisallow:$/m);
});

async function get(path, type) {
    const url = new URL(path, base);
    assert.equal(url.origin, new URL(base).origin);
    const response = await fetch(url, { headers: { Accept: type } });
    assert.equal(response.status, 200, path);
    assert.equal(response.headers.get('content-type').split(';')[0], type, path);
    return response;
}

function post(payload, headers = {}) {
    return fetch(new URL('/mcp', base), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json, text/event-stream', ...headers },
        body: JSON.stringify(payload),
    });
}

function rpc(method, params = {}, headers) {
    return post({ jsonrpc: '2.0', id: 0, method, params }, headers);
}

describe('published documentation', { skip: !base && 'Set DEVDOCS_URL to a running website' }, () => {
    test('the edge serves the declared Content Signals', async () => {
        const robots = await (await get('/robots.txt', 'text/plain')).text();
        assert.deepEqual(robots.match(/^Content-Signal:.*$/gmi), [
            'Content-Signal: search=yes, ai-input=yes, ai-train=yes',
        ]);
    });

    test('the final guide links to the catalog, index and matching Markdown source', async () => {
        const html = await get('/', 'text/html');
        assert.equal(new URL(html.url).pathname, '/docs/main');
        const links = html.headers.get('link');
        assert.match(links, /<\/\.well-known\/api-catalog>; rel="api-catalog"/);
        assert.match(links, /<\/llms\.txt>; rel="index"/);
        assert.match(links, /<\/docs\/main\/installation-guide\.md>; rel="alternate"; type="text\/markdown"/);
        const page = await html.text();
        assert.ok(page.includes('registerTool(') && page.includes(tool));
        assert.ok(page.includes('rel="ai-catalog"'));

        const markdown = await get('/docs/main', 'text/markdown');
        for (const response of [html, markdown]) {
            assert.match(response.headers.get('vary'), /\bAccept\b/i);
        }
        const source = await get('/docs/main/installation-guide.md', 'text/markdown');
        assert.equal(await markdown.text(), await source.text());
        const again = await fetch(html.url, { headers: { Accept: 'text/markdown;q=0' } });
        assert.match(again.headers.get('content-type'), /^text\/html/);
        assert.ok((await again.text()).includes('registerTool('));
        const topics = await (await get('/llms.txt', 'text/plain')).text();
        assert.ok(topics.includes(new URL('/docs/main/installation-guide.md', base).href));
        const missing = await fetch(new URL('/docs/main/this-page-does-not-exist', base));
        assert.equal(missing.status, 404);
        assert.doesNotMatch(missing.headers.get('link') ?? '', /rel="alternate"/);
        assert.ok(!(await missing.text()).includes('registerTool('));
    });

    test('both catalogs point to the published API descriptions', async () => {
        const catalog = await get('/.well-known/api-catalog', 'application/linkset+json');
        assert.equal(catalog.headers.get('set-cookie'), null);
        const { linkset } = await catalog.json();
        assert.deepEqual(linkset.map(item => new URL(item.anchor).pathname).sort(), [search, '/mcp']);
        const discovery = await get('/.well-known/ai-catalog.json', 'application/json');
        assert.equal(discovery.headers.get('access-control-allow-origin'), '*');
        const { specVersion, host, entries } = await discovery.json();
        assert.ok(specVersion && host.displayName && host.identifier);
        assert.equal(entries.length, linkset.length);
        for (const { url, identifier, type } of entries) {
            assert.ok(identifier.startsWith('urn:air:' + new URL(base).hostname + ':'));
            assert.ok(linkset.some(item => item['service-desc'].some(link => link.href === url && link.type === type)));
            const description = await (await get(url, 'application/json')).json();
            if (new URL(url).pathname === card) {
                assert.equal(description.remotes[0].url, new URL('/mcp', base).href);
                assert.equal(description.transport.endpoint, description.remotes[0].url);
                assert.ok(description.serverInfo.version && description.capabilities.tools);
            } else {
                assert.ok(description.paths[search].get && description.paths['/docs/main/{page}.md'].get);
            }
        }
    });

    test('published skill bytes match the index digest and describe the tool', async () => {
        const index = await get('/.well-known/agent-skills/index.json', 'application/json');
        const [skill] = (await index.json()).skills;
        assert.equal(skill.type, 'skill-md');
        const file = await get(skill.url, 'text/markdown');
        const bytes = Buffer.from(await file.arrayBuffer());
        assert.equal(skill.digest, 'sha256:' + createHash('sha256').update(bytes).digest('hex'));
        assert.ok(bytes.includes('name: ' + skill.name) && bytes.includes(tool));
    });

    test('HTTP and MCP search return the same working section and source links', async () => {
        const query = 're-encrypt and verify';
        const response = await get(search + '?q=' + encodeURIComponent(query), 'text/markdown');
        const results = await response.text();
        const [, section, source] = results.match(/\]\(([^)]+#content-re-encrypt-and-verify)\) \(\[Markdown\]\(([^)]+)\)/);
        assert.match(await (await get(section, 'text/html')).text(), /id="content-re-encrypt-and-verify"/);
        assert.match(await (await get(source, 'text/markdown')).text(), /Re-encrypt and verify/);

        const init = await (await rpc('initialize', { protocolVersion: '2025-11-25' })).json();
        assert.equal(init.id, 0);
        assert.equal(init.result.protocolVersion, '2025-11-25');
        const notification = await post({ jsonrpc: '2.0', method: 'notifications/initialized' });
        assert.equal(notification.status, 202);
        assert.equal(await notification.text(), '');
        const list = await (await rpc('tools/list')).json();
        assert.deepEqual(list.result.tools.map(item => item.name), [tool]);
        assert.equal(list.result.tools[0].annotations.readOnlyHint, true);
        const call = await rpc('tools/call', { name: tool, arguments: { query } });
        assert.match(call.headers.get('cache-control'), /no-store/);
        assert.equal((await call.json()).result.content[0].text, results);
    });

    test('per-request MCP negotiation validates the mirrored headers', async () => {
        const version = '2026-07-28';
        const headers = { 'MCP-Protocol-Version': version, 'Mcp-Method': 'tools/list' };
        const params = { _meta: { 'io.modelcontextprotocol/protocolVersion': version } };
        const { result } = await (await rpc('tools/list', params, headers)).json();
        assert.equal(result.resultType, 'complete');
        assert.equal(result.cacheScope, 'public');
        assert.ok(result.ttlMs > 0);
        const mismatch = await rpc('tools/call', params, headers);
        assert.equal(mismatch.status, 400);
        assert.equal((await mismatch.json()).error.code, -32020);
        const call = { ...params, name: tool, arguments: { query: 'plugins' } };
        const callHeaders = { ...headers, 'Mcp-Method': 'tools/call', 'Mcp-Name': tool };
        const called = await (await rpc('tools/call', call, callHeaders)).json();
        assert.match(called.result.content[0].text, /\/docs\/main\/plugins\.md/);
        const wrongName = await rpc('tools/call', call, { ...callHeaders, 'Mcp-Name': 'wrong' });
        assert.equal((await wrongName.json()).error.code, -32020);
        const unsupported = await rpc('tools/list', {}, { 'MCP-Protocol-Version': 'unknown' });
        assert.equal((await unsupported.json()).error.code, -32022);
    });

    test('rejects invalid input, cross-origin calls and unknown tools', async () => {
        for (const suffix of ['', '?q[]=array', '?q=' + 'x'.repeat(121)]) {
            assert.equal((await fetch(new URL(search + suffix, base))).status, 400);
        }
        const stream = await fetch(new URL('/mcp', base));
        assert.equal(stream.status, 405);
        assert.equal(stream.headers.get('allow'), 'POST');
        assert.equal((await rpc('tools/list', {}, { Origin: 'https://other.invalid' })).status, 403);
        assert.equal((await rpc('tools/list', {}, { 'Content-Type': 'text/plain' })).status, 415);
        assert.equal((await post([])).status, 400);
        assert.equal((await (await rpc('unknown')).json()).error.code, -32601);
        for (const params of [{ name: 'unknown' }, { name: tool, arguments: { query: ['plugins'] } }]) {
            const response = await rpc('tools/call', params);
            assert.equal((await response.json()).error.code, -32602);
        }
    });
});
