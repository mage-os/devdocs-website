@php
    $illustration = match ($section) {
        'Introduction' => 'platform',
        'Getting started' => 'rocket',
        'Architecture' => 'layers',
        'Development basics' => 'terminal',
        'Frontend development' => 'browser',
        'Hyvä' => 'mountains',
        'Daffodil' => 'daffodil',
        'Luma' => 'storefront',
        'Backend development' => 'database',
        'APIs' => 'api',
        'Testing' => 'flask',
        'Extensions' => 'puzzle',
        'Security' => 'shield',
        'Performance & scalability' => 'speedometer',
        'Deployment & DevOps' => 'cloud',
        'Tutorials & examples' => 'tutorial',
        'Mage-OS modules' => 'modules',
        'Optional Mage-OS Lab modules' => 'microscope',
        'Mago AI assistant' => 'assistant',
        'Community & support' => 'conversation',
        'File references' => 'folder',
        'References' => 'manual',
        default => 'platform',
    };
@endphp
<svg class="guide-art" data-illustration="{{ $illustration }}" viewBox="0 0 360 236" fill="none" aria-hidden="true" focusable="false">
    <defs>
        <pattern id="grid" width="56" height="28" patternUnits="userSpaceOnUse">
            <path d="M0 0 56 28M56 0 0 28" stroke="currentColor" stroke-width=".65"/>
        </pattern>
        <radialGradient id="fade">
            <stop offset=".45" stop-color="white"/>
            <stop offset="1" stop-color="white" stop-opacity="0"/>
        </radialGradient>
        <mask id="grid-fade">
            <ellipse cx="180" cy="122" rx="182" ry="118" fill="url(#fade)"/>
        </mask>
        <linearGradient id="tile-top" x2=".8" y2="1">
            <stop stop-color="var(--art-top)"/>
            <stop offset="1" stop-color="var(--art-face)"/>
        </linearGradient>
        <linearGradient id="tile-side">
            <stop stop-color="var(--art-side)"/>
            <stop offset=".48" stop-color="var(--art-shade)"/>
            <stop offset=".52" stop-color="var(--art-side)"/>
            <stop offset="1" stop-color="var(--art-face)"/>
        </linearGradient>
        <linearGradient id="orange-top" x2=".9" y2="1">
            <stop stop-color="#ffb258"/>
            <stop offset=".6" stop-color="#ff8025"/>
            <stop offset="1" stop-color="#ff6711"/>
        </linearGradient>
        <linearGradient id="orange-side" x2="0" y2="1">
            <stop stop-color="#f75009"/>
            <stop offset="1" stop-color="#d83c02"/>
        </linearGradient>
        <filter id="soft-shadow" x="-35%" y="-70%" width="170%" height="240%">
            <feGaussianBlur stdDeviation="6"/>
        </filter>
        <g id="tile" stroke="var(--art-edge)" stroke-width="1">
            <path fill="url(#tile-side)" d="M-96 0v15q0 4 7 8l81 41q8 4 16 0l81-41q7-4 7-8V0Z"/>
            <path fill="url(#tile-top)" d="M-89-6-8-47q8-4 16 0L89-6q14 6 0 12L8 47q-8 4-16 0L-89 6q-14-6 0-12Z"/>
            <path stroke="var(--art-edge)" d="M0 50v15"/>
            <path stroke="var(--art-vent)" stroke-width="2.5" stroke-linecap="round" d="m-78 20 24 12"/>
            <g stroke="none" fill="#ff7614">
                <circle cx="65" cy="26.5" r="2"/><circle cx="72" cy="23" r="2"/>
                <circle cx="79" cy="19.5" r="2" fill="var(--art-vent)"/>
            </g>
        </g>
        <g id="cube">
            <path fill="url(#orange-top)" d="M0 0 14-7 28 0 14 7Z"/>
            <path fill="url(#orange-side)" d="m0 0 14 7v16L0 16Z"/>
            <path fill="#ff922d" d="M28 0 14 7v16l14-7Z"/>
        </g>
    </defs>

    <path d="M0 0h360v236H0Z" mask="url(#grid-fade)" fill="url(#grid)" opacity=".55"/>
    <g stroke="currentColor" stroke-linejoin="round">
        <path d="m42 145 63 32 28-14M73 87l59-30 52 26m55 92 43 21 44-22m-83-70 54-27 30 15"/>
        <path stroke-dasharray="3 4" d="M61 75v45l57 29m142-32 43 22V72M180 69V19"/>
        <path d="M95 48h8m-4-4v8m222 81h8m-4-4v8M67 176h8m-4-4v8m175-142h8m-4-4v8"/>
        <g fill="var(--art-top)">
            <circle cx="42" cy="145" r="3"/><circle cx="180" cy="19" r="3"/><circle cx="326" cy="174" r="3"/>
        </g>
    </g>
    <g stroke="#ff8839" stroke-width="1.25">
        <path d="m107 117-43 22-38-19M259 146l32 16 45-23" stroke-dasharray="4 4"/>
        <circle cx="26" cy="120" r="3" fill="var(--art-top)"/>
        <circle cx="336" cy="139" r="3" fill="var(--art-top)"/>
        <circle cx="105" cy="177" r="2.5" fill="#ff8839"/>
        <circle cx="282" cy="196" r="2.5" fill="#ff8839"/>
    </g>

    <g transform="translate(180 0)">
        <path d="m-93 178 93-47 93 47-93 47Z" filter="url(#soft-shadow)" fill="#071126" opacity=".17"/>
        <use href="#tile" y="146"/>
        <path d="m-90 143 90-45 90 45-90 45Z" filter="url(#soft-shadow)" fill="#19273b" opacity=".27"/>
        <use href="#tile" y="118"/>
        <path d="m-70 118 70-35 70 35-70 35Z" stroke="var(--art-edge)" stroke-dasharray="4 4"/>
        <path d="m-69 114 69-35 69 35-69 35Z" filter="url(#soft-shadow)" fill="#ed5e0b" opacity=".26"/>
    </g>

    <g class="art-object" stroke-linejoin="round" stroke-linecap="round">
        @include('partials.illustrations.'.$illustration)
    </g>
    <g class="art-cubes">
        <use href="#cube" x="47" y="73"/>
        <use href="#cube" transform="translate(293 59) scale(.72)"/>
        <use href="#cube" transform="translate(271 169) scale(.51)"/>
    </g>
</svg>
