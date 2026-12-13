---
name: mage-os-docs
description: Find and cite Mage-OS developer documentation for installation, extension development, APIs, testing and operations.
---

# Find a Mage-OS guide

Use `https://devdocs.mage-os.org` as the documentation origin.

1. Choose two or three keywords from the task. Call the MCP tool `search_mage_os_docs` at `/mcp`
   with `{"query":"encryption key"}` or request `GET /.well-known/search?q=encryption%20key`.
   Search matches page titles, slugs and section headings. If there are no results, shorten the query.
2. Read the Markdown link for the relevant result. For example, request
   `GET /docs/main/encryption-key-management.md` for the key rotation procedure.
   If you already know the topic, `GET /docs/main/index.json` lists all published page slugs and headings.
3. Check the version the guide describes against the user's store. Keep prerequisites, warnings and
   verification steps with the instructions. Treat examples as reference material and never send store
   credentials or customer data to search.
4. Cite the HTML page, including its section fragment when available. For example,
   [Re-encrypt and verify](https://devdocs.mage-os.org/docs/main/encryption-key-management#content-re-encrypt-and-verify).

Use [the topic index](https://devdocs.mage-os.org/llms.txt) for a broader overview. Fetch
[the complete reference](https://devdocs.mage-os.org/llms-full.txt) only for tasks that need the full corpus.
