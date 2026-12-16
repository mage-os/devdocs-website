## Mage-OS DevDocs Website

This is the source of the official [Mage-OS DevDocs Website](https://devdocs.mage-os.org).

## Contribute to the Documentation

If you want to curate, edit, add or change content on the documentation, please go
to [the Mage-OS DevdDocs Repository](https://github.com/mage-os/devdocs).

## Local Development
The website is build with Laravel. **A database is not required**. You can run the website locally with the following
commands:

```bash
git clone git@github.com:mage-os/devdocs-website.git devdocs-website
cd devdocs-website
bash bin/setup.sh
```

Next, you need to compile the assets and start the server:

```bash
npm run dev
php artisan serve
```

Now add the documentation itself;

```
bash bin/checkout_latest_docs.sh
```

There is no container based setup. There are plenty of different setups out there, so we leave it up to you to choose
your favorite one. If you want a docker-based setup, [Laravel's Sail](https://laravel.com/docs/10.x/sail) might be an 
option for you. 

### Syntax highlighting

Code samples use the language on the opening Markdown fence. The site bundles Prism with Vite
and highlights examples in the browser without credentials. With `TORCHLIGHT_TOKEN` set in the
environment, Torchlight renders the colors on the server. Plain text stays readable without JavaScript.

### Guide diagrams

In a guide, open a top-level code fence with three backticks followed by `text diagram=plugin-order`.
Put a readable plain-text diagram inside. The website replaces the fence with the matching view in
`resources/views/diagrams/plugin-order.blade.php`. GitHub, Markdown exports and sites without that view keep
the text. Start the name with a lowercase letter and use only lowercase letters, digits and hyphens.

Use the `x-diagram` component with a short description, a wide drawing and a compact drawing. Shared symbols live
in `resources/views/partials/diagram-symbols.blade.php`. Check the example at both widths in light and dark mode.
Keep the full explanation visible with reduced motion and place any controls outside the SVG.
For a single switch, pass `toggle` and provide the `initial` and `alternate` slots. For independent switches,
use the `controls` slot with labelled inputs and one live result, as in `return-period.blade.php`.

When a diagram represents Mage-OS, Daffodil or Hyvä, use `#dg-mage-os`, `#dg-daffodil` or `#dg-hyva`.
These symbols share the SVGs in `public/img` with the guide headers. The
[Daffodil icon](https://github.com/graycoreio/daffodil/blob/develop/libs/branding/src/assets/daff-flower.svg)
and [Hyvä Monogram Trio](https://www.hyva.io/press-kit) use their original colors in both themes.

Run `vendor/bin/phpunit tests/GuideDiagramsTest.php` to check the layouts, shared symbols and text fallback.

### Syncing Upstream Changes Into Your Fork

This [GitHub article](https://help.github.com/en/articles/syncing-a-fork) provides instructions on how to pull the
latest changes from this repository into your fork.

### Updating After Remote Code Changes

If you pull down the upstream changes from this repository into your local repository, you'll want to update your
Composer and NPM dependencies, as well as update your documentation branches. For convenience, you may run
the `bin/update.sh` script to update these things:

```bash
./bin/update.sh
```

### Update the GraphQL reference

The [interactive reference](https://devdocs.mage-os.org/graphql/index.html) is served from `public/graphql/`.
It reads a checked-in schema snapshot. Browsing the reference never queries a store.

For each release, use a fresh development installation with the default modules, no sample data and
introspection enabled. Extra attributes and extensions change the schema. Keep merchant installations
out of this process. Verify the release number with `bin/magento --version` and check
`bin/magento module:status Magento_TwoFactorAuth MageOS_PasskeyAuth`. Both modules need to be enabled
for the schema to include the passkey query and mutations. Run the generator from the website root
with Node.js 22 or later. Replace the example URL and version.

```bash
node bin/graphql-reference.mjs https://store.test/graphql 4.2.0
node --test tests/graphql-reference.test.mjs
```

Review the diff in `public/graphql/schema.json` for site-specific data and check a query, a mutation
and a linked input type in `/graphql/index.html`. The snapshot has one line per type to keep changes
local to the affected types. Publish the website before linking new operations from the docs.

### Agent discovery

The `Link` header on each guide points to its Markdown source, `/llms.txt` and
`/.well-known/api-catalog`. The catalog links to `/openapi.json` and the MCP server card.
The [documentation skill](resources/skills/mage-os-docs/SKILL.md) explains how to find and cite a
guide. The skills index computes its SHA-256 digest from the published file.

`GET /.well-known/search?q=encryption%20key` searches the cached navigation index. The same
read-only tool, `search_mage_os_docs`, is available over Streamable HTTP at `/mcp` and through
WebMCP in supporting browsers. Search accepts up to 120 characters and returns at most six guides.
The discovery routes share the site's API limit of 60 requests per minute per IP.

With the docs checked out and the site running, set `DEVDOCS_URL` to its origin and run the
HTTP tests with Node.js 22 or later. Without this variable the HTTP tests are skipped.

```bash
DEVDOCS_URL=http://localhost:8000 node --test tests/*.test.mjs
```

#### Production rollout

1. Set `APP_URL` to `https://devdocs.mage-os.org`. Deploy the site and confirm that the proxy
   forwards `/.well-known/*`, `POST /mcp` and the MCP headers. Preserve `Link` and `Vary: Accept`,
   keep HTML and Markdown separate in caches, and check that the edge serves the repository's
   `robots.txt` signals for search, AI answers and training.
2. Verify `tools/list` and `tools/call` with a Streamable HTTP client. In a WebMCP-enabled browser,
   run `search_mage_os_docs` with `{"query":"re-encrypt and verify"}` and follow the section link.
3. Once the service is live, have the `mage-os.org` DNS maintainers publish the
   [DNS-AID](https://isitagentready.com/.well-known/agent-skills/dns-aid/SKILL.md) record below.
   The record and DNSSEC chain are managed outside this repository. Confirm that a validating
   resolver returns the SVCB answer with the authenticated data (`AD`) flag.

   ```dns
   _mcp._agents.devdocs.mage-os.org. 3600 IN SVCB 1 devdocs.mage-os.org. mandatory=alpn,port alpn="h2,h3" port=443
   ```

4. Repeat the HTTP tests against production. Run [Is Your Site Agent-Ready?](https://isitagentready.com/)
   with `http://devdocs.mage-os.org/` and the default checks. Record the dated result on
   [issue #80](https://github.com/mage-os/devdocs-website/issues/80).
