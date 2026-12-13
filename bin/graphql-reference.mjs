// Run against a clean development installation. Only the schema is requested.
import { writeFile } from 'node:fs/promises';

const [endpoint, version] = process.argv.slice(2);
if (!endpoint || !/^\d+\.\d+\.\d+$/.test(version)) {
    throw new Error('Usage: node bin/graphql-reference.mjs https://store.test/graphql 4.1.0');
}

const ref = depth => depth ? 'name kind ofType { ' + ref(depth - 1) + ' }' : 'name kind';
const query = `query Reference {
    __schema {
        queryType { name }
        mutationType { name }
        types {
            name kind description
            fields(includeDeprecated: true) {
                name description type { ...TypeRef }
                args { ...Input }
                isDeprecated deprecationReason
            }
            inputFields { ...Input }
            enumValues(includeDeprecated: true) { name description isDeprecated deprecationReason }
            interfaces { name }
            possibleTypes { name }
        }
    }
}
fragment TypeRef on __Type { ${ref(8)} }
fragment Input on __InputValue { name description defaultValue type { ...TypeRef } }`;

const response = await fetch(endpoint, {
    method: 'POST',
    redirect: 'error',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ query }),
    signal: AbortSignal.timeout(30000),
});
if (!response.ok) throw new Error('Introspection returned HTTP ' + response.status);
const { data, errors } = await response.json();
if (errors?.length) throw new Error(errors.map(error => error.message).join('\n'));
const schema = data.__schema;
if (!schema.queryType || !schema.mutationType) throw new Error('Missing Mage-OS operation types');

function typeName(type) {
    if (!type) throw new Error('Type nesting exceeds the introspection depth');
    if (type.kind === 'NON_NULL') return typeName(type.ofType) + '!';
    if (type.kind === 'LIST') return '[' + typeName(type.ofType) + ']';
    return type.name;
}

function sorted(items) {
    return [...(items ?? [])].sort((a, b) => (a.name > b.name) - (a.name < b.name));
}

function field(item) {
    return {
        name: item.name,
        type: item.type && typeName(item.type),
        description: item.description?.trim() || undefined,
        defaultValue: item.defaultValue ?? undefined,
        deprecated: item.isDeprecated ? item.deprecationReason || 'Deprecated' : undefined,
        args: item.args?.length ? sorted(item.args).map(field) : undefined,
    };
}

const types = sorted(schema.types).filter(type => !type.name.startsWith('__')).map(type => ({
    name: type.name,
    kind: type.kind,
    description: type.description?.trim() || undefined,
    fields: sorted(type.fields ?? type.inputFields ?? type.enumValues).map(field),
    interfaces: type.interfaces?.length ? sorted(type.interfaces).map(t => t.name) : undefined,
    possibleTypes: type.possibleTypes?.length ? sorted(type.possibleTypes).map(t => t.name) : undefined,
}));
const metadata = { version, query: schema.queryType.name, mutation: schema.mutationType.name };
const json = JSON.stringify(metadata).slice(0, -1) + ',"types":[\n'
    + types.map(type => JSON.stringify(type)).join(',\n') + '\n]}\n';
await writeFile(new URL('../public/graphql/schema.json', import.meta.url), json);
console.log('Wrote ' + types.length + ' types for Mage-OS ' + version);
