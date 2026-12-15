import assert from 'node:assert/strict';
import { test } from 'node:test';
import { highlight } from '../resources/js/highlight.js';

test('Mage-OS commands, options and arguments are distinct', () => {
    const html = highlight('bin/magento setup:install --base-url="https://shop.example/"', 'bash');
    assert.match(html, /executable function">bin\/magento</);
    assert.match(html, /subcommand keyword">setup:install</);
    assert.match(html, /parameter variable">--base-url</);
    assert.match(html, /token string/);
});

test('highlighting escapes markup and preserves the source of each sample', () => {
    for (const [language, code] of [
        ['xml', '<type name="Vendor\\Example"><plugin name="demo"/></type>'],
        ['php', '<?php\nreturn $item->getData("name");'],
        ['php', 'public function execute(): void {}'],
        ['html', '<script>alert(1)</script>'],
        ['graphql', 'query GetProducts { products { total_count } }'],
        ['json', '{"label":"A & B"}'],
        ['javascript', 'const result = items.map(i => i.id);'],
        ['sql', 'SELECT * FROM sales_order;'],
        ['less', '@color: #fb6400;'],
    ]) {
        const html = highlight(code, language);
        assert.match(html, /class="token /, language);
        assert.doesNotMatch(html, /<script>|<type |<plugin /);
        assert.equal(html.replace(/<\/?span[^>]*>/g, '').replaceAll('&lt;', '<').replaceAll('&amp;', '&'), code);
    }
});

test('unknown fences are left alone', () => {
    assert.equal(highlight('demo', 'unrecognised'), null);
    assert.equal(highlight('demo', 'constructor'), null);
});
