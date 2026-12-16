import Prism from 'prismjs';
import 'prismjs/components/prism-markup-templating.js';
import 'prismjs/components/prism-php.js';
import 'prismjs/components/prism-bash.js';
import 'prismjs/components/prism-json.js';
import 'prismjs/components/prism-graphql.js';
import 'prismjs/components/prism-sql.js';
import 'prismjs/components/prism-nginx.js';
import 'prismjs/components/prism-yaml.js';
import 'prismjs/components/prism-less.js';
import 'prismjs/components/prism-ini.js';
import 'prismjs/components/prism-markdown.js';
import 'prismjs/components/prism-diff.js';

// Load tagged templates after their languages and before TypeScript clones JavaScript.
import 'prismjs/components/prism-js-templates.js';
import 'prismjs/components/prism-typescript.js';

// Reuse Prism's tagged template rules for Angular's inline HTML and CSS properties.
const templates = Prism.languages.typescript['template-string'];
const literal = templates.find(rule => rule.inside.interpolation).pattern.source;
for (const [property, language] of [['template', 'html'], ['styles', 'css']]) {
    const tagged = templates.find(rule => rule.inside['embedded-code']?.alias === language);
    templates.unshift({
        ...tagged,
        pattern: new RegExp(`(\\b${property}\\s*:\\s*)${literal}`),
    });
}

// The built-in option pattern skips hyphenated flags such as --base-url.
Prism.languages.bash.parameter.pattern = /(^|\s)--?(?:\w+:[+-]?)?[\w.-]+(?=[=\s]|$)/;

// Prism's shell dictionary doesn't know project executables or colon-separated CLI commands.
Prism.languages.insertBefore('bash', 'function', {
    executable: {
        pattern: /(^|[\s;|&])(?:\.\/)?(?:bin\/magento|vendor\/bin\/[\w.-]+|composer|warden|php|mariadb|valkey-cli)(?=\s|$)/,
        lookbehind: true,
        alias: 'function',
    },
    subcommand: {
        pattern: /(^|\s)[a-z][\w-]*(?::[\w-]+)+(?=\s|$)/,
        lookbehind: true,
        alias: 'keyword',
    },
});

Prism.languages.cron = {
    schedule: { pattern: /^(?:[\d*,/-]+\s+){5}/m, alias: 'number' },
    command: { pattern: /.+/, inside: Prism.languages.bash },
};

export function highlight(source, language) {
    const grammar = Object.hasOwn(Prism.languages, language) && Prism.languages[language];
    if (!grammar || typeof grammar !== 'object') return null;

    return Prism.highlight(source, grammar, language);
}
