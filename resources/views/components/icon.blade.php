@props(['name'])

<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('Introduction')
            <path d="M12 6C9 4 5 4 2 5v15c3-1 7-1 10 1 3-2 7-2 10-1V5c-3-1-7-1-10 1v15"/>
            @break
        @case('Getting started')
            <path d="M8 15 6 9c4-5 8-7 15-7 0 7-2 11-7 15l-6-2Zm-2-5-4 1 2-5 6-1m4 12-1 5 5-2 1-7M6 17c-2-1-3 1-4 5 4-1 6-2 5-4"/>
            <circle cx="15" cy="8" r="2"/>
            @break
        @case('Architecture')
            <path d="m12 3 10 5-10 5L2 8l10-5ZM2 12l10 5 10-5M2 16l10 5 10-5"/>
            @break
        @case('Development basics')
            <path d="m7 7-5 5 5 5m10-10 5 5-5 5M14 4l-4 16"/>
            @break
        @case('Frontend development')
            <rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20M6 6.5h.01M9 6.5h.01"/>
            @break
        @case('Hyvä')
            <path d="M3 19 10 5l4 8 3-6 5 12H3Zm5-10 3 1 1-1m-1 10 3-6"/>
            @break
        @case('Daffodil')
            <path d="M12 5c2-6 7-2 5 1 6-1 6 6 0 5 2 4-3 7-5 2-2 5-7 2-5-2-6 1-6-6 0-5-2-3 3-7 5-1Zm0 8v9m0 0c0-4 3-6 8-6-1 4-4 6-8 6Zm0 0c0-3-3-5-7-5 1 3 3 5 7 5Z"/>
            <circle cx="12" cy="8.5" r="2"/>
            @break
        @case('Luma')
        @case('light')
            <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/>
            @break
        @case('Backend development')
            <rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/>
            <path d="M7 7.5h.1m-.1 9h.1"/>
            @break
        @case('APIs')
            <circle cx="6" cy="12" r="3"/><circle cx="18" cy="5" r="3"/><circle cx="18" cy="19" r="3"/><path d="m9 10.5 6.5-4M9 13.5l6.5 4"/>
            @break
        @case('Testing')
            <path d="M8 3h8m-6 0v7l-6 9a1.5 1.5 0 0 0 1.4 2h13.2a1.5 1.5 0 0 0 1.4-2l-6-9V3M7 15h10"/>
            @break
        @case('Extensions')
            <path d="M4 5h5a3 3 0 1 1 6 0h4v5a3 3 0 1 1 0 6v4h-5a3 3 0 1 0-6 0H4v-5a3 3 0 1 0 0-6Z"/>
            @break
        @case('Security')
            <path d="M12 2c3 2 5 3 8 3v6c0 5-3 8-8 11-5-3-8-6-8-11V5c3 0 5-1 8-3Zm-3.5 9.5 2.5 2.4 4.5-5"/>
            @break
        @case('Performance & scalability')
            <path d="M3 18a10 10 0 1 1 18 0H3Zm8-3 5-6M6 12h1m10 0h1m-6-6v1"/>
            @break
        @case('Deployment & DevOps')
            <path d="M7 18H6a5 5 0 0 1-.7-10 7 7 0 0 1 13.4 2A4 4 0 0 1 18 18h-1m-5 3V11m-3 3 3-3 3 3"/>
            @break
        @case('Tutorials & examples')
            <path d="M4 3h13a2 2 0 0 1 2 2v16H6a2 2 0 0 1-2-2V3Zm0 16a2 2 0 0 1 2-2h13M8 7l2 2-2 2m4 0h3"/>
            @break
        @case('Mage-OS modules')
            <path d="m12 2 9 5v10l-9 5-9-5V7l9-5ZM3 7l9 5 9-5m-9 5v10M7.5 4.5l9 5"/>
            @break
        @case('Mago AI assistant')
            <path d="m10 5 2.5 6 6 2.5-6 2.5-2.5 6-2.5-6-6-2.5 6-2.5L10 5Zm9-3v6m-3-3h6"/>
            @break
        @case('Community & support')
            <circle cx="9" cy="8" r="4"/><path d="M2 20v-1a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v1m1-16a4 4 0 0 1 0 8m5 8v-1a4 4 0 0 0-3-4"/>
            @break
        @case('edit')
            <path d="m15 5 4 4M4 20l5-1L21 7a2 2 0 0 0 0-3l-1-1a2 2 0 0 0-3 0L5 15l-1 5Z"/>
            @break
        @case('markdown')
            <rect x="1" y="5" width="22" height="14" rx="2"/><path d="M5 15V9l3 3 3-3v6m6-6v6m-2-2 2 2 2-2"/>
            @break
        @case('chevron')
            <path d="m9 6 6 6-6 6"/>
            @break
        @case('external')
            <path d="M6 18 18 6M7 6h11v11"/>
            @break
        @case('up')
            <path d="M12 20V4m-7 7 7-7 7 7"/>
            @break
        @case('menu')
            <path d="M3 5h18M3 12h18M3 19h18"/>
            @break
        @case('close')
            <path d="m5 5 14 14M5 19 19 5"/>
            @break
        @case('dark')
            <path d="M20.5 13.5a9 9 0 1 1-10-10 7 7 0 0 0 10 10Z"/>
            @break
        @case('system')
            <rect x="2" y="4" width="20" height="13" rx="2"/><path d="M12 17v4m-4 0h8"/>
            @break
        @case('check')
            <path d="m4 12 5 5L20 6"/>
            @break
        @case('list')
            <path d="M8 6h13M8 12h10M8 18h13M3 6h.1M3 12h.1M3 18h.1"/>
            @break
        @case('search')
            <circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/>
            @break
        @default
            <path d="M5 3h10l4 4v14H5V3Zm9 0v5h5M9 12h6m-6 4h6"/>
    @endswitch
</svg>
