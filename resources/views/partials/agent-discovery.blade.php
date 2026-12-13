<link rel="ai-catalog" href="/.well-known/ai-catalog.json">
<meta name="agent:endpoint" content="{{ url('/.well-known/search') }}?q={query}">
<meta name="agent:method" content="GET">
<meta name="agent:instructions" content="{{ $searchTool['description'] }}">
<meta name="agent:documentation" content="{{ url('/.well-known/agent-skills/mage-os-docs/SKILL.md') }}">
<script>
    (async () => {
        const context = document.modelContext ?? navigator.modelContext;
        if (!context?.registerTool) return;

        await context.registerTool({
            ...{{ Illuminate\Support\Js::from($searchTool) }},
            async execute({ query }) {
                const url = new URL('/.well-known/search', location.origin);
                url.searchParams.set('q', query);
                const response = await fetch(url, { credentials: 'omit' });
                if (!response.ok) throw new Error('Documentation search failed (' + response.status + ')');
                return { content: [{ type: 'text', text: await response.text() }] };
            },
        });
    })().catch(error => console.warn('Could not register documentation search', error));
</script>
