import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import test from 'node:test';

const file = new URL('../public/graphql/schema.json', import.meta.url);
const schema = JSON.parse(await readFile(file, 'utf8'));
const types = new Map(schema.types.map(type => [type.name, type]));
const field = (type, name) => types.get(type).fields.find(entry => entry.name === name);

test('the guide links resolve and preserve defaults and required input fields', () => {
    const products = field(schema.query, 'products');
    assert.equal(products.type, 'Products');
    assert.equal(products.args.find(arg => arg.name === 'pageSize').defaultValue, '20');
    assert.equal(field(schema.mutation, 'placeOrder').type, 'PlaceOrderOutput');
    assert.equal(field('PlaceOrderInput', 'cart_id').type, 'String!');
    assert.ok(field('ProductInterface', 'attribute_set_id').deprecated);
});

test('the reference includes the passkey operations from the bundled module', () => {
    assert.equal(field(schema.query, 'customerPasskeys')?.type, '[CustomerPasskey]');
    const mutations = {
        createPasskeyAuthenticationOptions: 'PasskeyCeremonyOptions',
        createPasskeyRegistrationOptions: 'PasskeyCeremonyOptions',
        deleteCustomerPasskey: 'DeleteCustomerPasskeyOutput',
        renameCustomerPasskey: 'CustomerPasskey',
        verifyPasskeyAuthentication: 'PasskeyAuthenticationResult',
        verifyPasskeyRegistration: 'CustomerPasskey',
    };
    for (const [name, type] of Object.entries(mutations)) {
        assert.equal(field(schema.mutation, name)?.type, type, name);
    }
});

test('each type, argument and field links to a known type', () => {
    assert.equal(types.size, schema.types.length);
    for (const type of schema.types) {
        for (const name of [...type.interfaces ?? [], ...type.possibleTypes ?? []]) {
            assert.ok(types.has(name), name);
        }
        for (const entry of type.fields) {
            if (type.kind === 'ENUM') continue;
            for (const item of [entry, ...entry.args ?? []]) {
                const name = item.type.replace(/[\[\]!]/g, '');
                assert.ok(types.has(name), type.name + '.' + item.name + ' refers to ' + name);
            }
        }
    }
});
