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

test('TypeScript highlights Angular components and GraphQL fragments', () => {
    const html = highlight(`@Component({
        template: \`<h2>{{ product.name }}</h2>\`,
        styles: \`h2 { color: red; }\`,
    })
    export class FeaturedProduct {
        readonly sku = input.required<string>();
    }`, 'typescript');
    assert.match(html, /token decorator/);
    assert.match(html, /keyword">readonly</);
    assert.match(html, /builtin">string</);
    assert.match(html, /token tag/);
    assert.match(html, /property">color</);

    const query = highlight('gql`fragment Options on ConfigurableProduct { sku }`', 'ts');
    assert.match(query, /keyword">fragment</);
});

test('highlighting escapes markup and preserves the source of each sample', () => {
    for (const [language, code] of [
        ['xml', '<type name="Vendor\\Example"><plugin name="demo"/></type>'],
        ['php', '<?php\nreturn $item->getData("name");'],
        ['php', 'public function execute(): void {}'],
        ['html', '<script>alert(1)</script>'],
        ['html', '<SCRIPT type="application/json">{"text":"A & B"}</SCRIPT>'],
        ['graphql', 'query GetProducts { products { total_count } }'],
        ['json', '{"label":"A & B"}'],
        ['javascript', 'const result = items.map(i => i.id);'],
        ['typescript', '@Component({ template: `<a [routerLink]="product.url">{{ product.name }} & more</a>` })'],
        ['sql', 'SELECT * FROM sales_order;'],
        ['less', '@color: #fb6400;'],
    ]) {
        const html = highlight(code, language);
        assert.match(html, /class="token /, language);
        const withoutTokens = html.replace(/<span class="token [\w -]+">|<\/span>/g, '');
        const escaped = code.replaceAll('&', '&amp;').replaceAll('<', '&lt;');
        assert.equal(withoutTokens, escaped, language);
    }
});

test('unknown fences are left alone', () => {
    assert.equal(highlight('demo', 'unrecognised'), null);
    assert.equal(highlight('demo', 'constructor'), null);
});
