{{-- Shared artwork, centred at (0, 0). Only included on illustrated guides. --}}
<svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="dg-orange" x2=".8" y2="1">
            <stop stop-color="#ffb356"/><stop offset="1" stop-color="#fa5b0a"/>
        </linearGradient>
        <linearGradient id="dg-face" x2="0" y2="1">
            <stop stop-color="var(--surface)"/><stop offset="1" stop-color="var(--subtle)"/>
        </linearGradient>
        <marker id="dg-next" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto" markerUnits="userSpaceOnUse">
            <path d="M1 1l5 3-5 3" fill="none" stroke="var(--orange)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </marker>
        <marker id="dg-muted" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto" markerUnits="userSpaceOnUse">
            <path d="M1 1l5 3-5 3" fill="none" stroke="var(--icon)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </marker>

        <image id="dg-mage-os" href="/img/Mage-OSLogoMark.svg" x="-40" y="-20" width="80" height="40"/>
        <image id="dg-daffodil" href="/img/daff-flower.svg" x="-38" y="-40" width="76" height="80"/>
        <image id="dg-hyva" href="/img/hyva-monogram-trio.svg" x="-32" y="-32" width="64" height="64"/>

        <g id="dg-box" stroke-linejoin="round">
            <path d="M0-26 26-13 0 0-26-13Z" fill="#ffb565"/>
            <path d="M-26-13 0 0V28L-26 15Z" fill="url(#dg-orange)"/>
            <path d="M26-13 0 0V28L26 15Z" fill="#d94a07"/>
            <path d="m-16-18 25 13v11l7-3v-11l-25-13Z" fill="#ffddb6"/>
            <path d="m-20 10 8 4" stroke="#fff1d9" stroke-width="2.4" stroke-linecap="round"/>
        </g>
        <g id="dg-shirt">
            <path d="M-9-21q9 7 18 0l11 5 7 12-10 5-3-5v25h-28V-4l-3 5-10-5 7-12Z" fill="url(#dg-orange)"/>
            <path d="M-9-21q9 12 18 0M-14 17h28m-28-21v-6m28 6v-6" fill="none" stroke="#dd540c" stroke-width="2"/>
            <path d="M3-6h7v6L6.5 2 3 0Z" fill="#ffdeb3"/>
        </g>
        <g id="dg-hoodie" stroke="var(--dg-edge)" stroke-linejoin="round">
            <path d="M-11-14q-1-11 11-11t11 11l9 5 6 25-8 2-4-16v20h-28V2l-4 16-8-2 6-25Z" fill="var(--dg-side)"/>
            <path d="M-11-14Q-9-22 0-22t11 8L0-6ZM-12 15l6-9H6l6 9Z" fill="var(--dg-shadow)"/>
            <path d="M-14 18h28"/>
            <path d="M-4-8V1M4-8v6" stroke="var(--orange)" stroke-width="2.5"/>
        </g>
        <g id="dg-mug">
            <path d="M12-10h4a10 10 0 0 1 0 20h-5" fill="none" stroke="#dc520c" stroke-width="5"/>
            <path d="M-22-15h36v27q0 8-18 8t-18-8Z" fill="url(#dg-orange)"/>
            <ellipse cx="-4" cy="-15" rx="18" ry="6" fill="#ffdeb3"/>
            <ellipse cx="-4" cy="-15" rx="14" ry="3.5" fill="#b8430a"/>
            <path d="M-16-5V9" stroke="#ffdeb3" stroke-width="3" stroke-linecap="round"/>
        </g>
        <g id="dg-slab" stroke="var(--dg-edge)" stroke-linejoin="round">
            <path d="M-29-2 0 12 29-2v8L0 21-29 6Z" fill="var(--dg-side)"/>
            <path d="M0 12 29-2v8L0 21Z" fill="var(--dg-shadow)"/>
            <path d="M-29-2 0-17 29-2 0 13Z" fill="url(#dg-face)"/>
            <path d="m-23 5 5 2.5" stroke="var(--orange)" stroke-linecap="round" stroke-width="2.6"/>
        </g>
        <g id="dg-server">
            <use href="#dg-slab" y="9"/><use href="#dg-slab" y="-2"/><use href="#dg-slab" y="-13"/>
            <path d="m-15-15 15-8 15 8-15 8Z" fill="url(#dg-orange)"/>
            <path d="M-7-15h14" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
        </g>
        <g id="dg-disk" stroke="var(--dg-edge)">
            <path d="M-23 0v12a23 9 0 0 0 46 0V0Z" fill="var(--dg-side)"/>
            <ellipse rx="23" ry="9" fill="url(#dg-face)"/>
            <circle cx="15" cy="12" r="2" fill="var(--orange)" stroke="none"/>
        </g>
        <g id="dg-db">
            <use href="#dg-disk" y="6"/><use href="#dg-disk" y="-7"/><use href="#dg-disk" y="-20"/>
            <ellipse cy="-20" rx="14" ry="5" fill="url(#dg-orange)"/>
        </g>
        <g id="dg-browser" stroke-linejoin="round">
            <rect x="-28" y="-20" width="56" height="43" rx="5" fill="var(--dg-shadow)" stroke="var(--dg-edge)"/>
            <rect x="-28" y="-23" width="56" height="43" rx="5" fill="var(--surface)" stroke="var(--dg-edge)"/>
            <path d="M-28-12h56" stroke="var(--dg-edge)"/>
            <circle cx="-21" cy="-17.5" r="1.7" fill="var(--orange)"/>
            <circle cx="-15" cy="-17.5" r="1.7" fill="var(--dg-edge)"/>
            <circle cx="-9" cy="-17.5" r="1.7" fill="var(--dg-edge)"/>
            <rect x="-20" y="-5" width="16" height="17" rx="2.5" fill="url(#dg-orange)"/>
            <path d="M3-3h16M3 3h12M3 9h8" stroke="var(--dg-edge)" stroke-width="2.5" stroke-linecap="round"/>
        </g>
        <g id="dg-shop" stroke-linejoin="round">
            <rect x="-24" y="-10" width="48" height="32" fill="var(--dg-side)" stroke="var(--dg-edge)" rx="2"/>
            <path d="M-18 22V2h13v20M1 2h17v13H1Z" fill="var(--surface)" stroke="var(--dg-edge)"/>
            <path d="M-28-9l7-14h42l7 14Z" fill="url(#dg-orange)"/>
            <path d="M-17-9l4-14h8l-1 14zm34 0-4-14H5l1 14Z" fill="#ffe1c1"/>
            <path d="M-28-9h56v3a5.6 5.6 0 0 1-11.2 0 5.6 5.6 0 0 1-11.2 0 5.6 5.6 0 0 1-11.2 0 5.6 5.6 0 0 1-11.2 0 5.6 5.6 0 0 1-11.2 0Z" fill="#dc520c"/>
        </g>
        <g id="dg-folder">
            <path d="M-26 17v-34q0-4 4-4h14l7 6h22q4 0 4 4v28Z" fill="#dd530e"/>
            <path d="M-21-10h41v25h-41Z" fill="#fff1d8"/>
            <path d="M-26 17l5-22q1-3 4-3h43q4 0 3 4l-5 21q-1 4-5 4h-41q-5 0-4-4Z" fill="url(#dg-orange)"/>
            <path d="M-16 12h10" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
        </g>
        <g id="dg-file" stroke-linejoin="round">
            <path d="M-20-24H6L20-10V26H-20Z" fill="var(--dg-side)" stroke="var(--dg-edge)"/>
            <path d="M-20-27H6L20-13V23H-20Z" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
            <path d="M6-27v14h14Z" fill="url(#dg-orange)"/>
            <path d="M-11-6H6M-11 2h22M-11 10H2" stroke="var(--icon)" stroke-width="2.4" stroke-linecap="round"/>
        </g>
        <g id="dg-clock">
            <circle cy="3" r="23" fill="var(--dg-shadow)" stroke="var(--dg-edge)"/>
            <circle r="23" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
            <path d="M0-16v16l11 6" stroke="var(--orange)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            <circle r="3" fill="var(--orange)"/>
            <path d="M-17 0h2M0 17v-2M17 0h-2" stroke="var(--icon)" stroke-width="2" stroke-linecap="round"/>
        </g>
        <g id="dg-code" fill="none" stroke="var(--orange)" stroke-linecap="round" stroke-linejoin="round" stroke-width="4">
            <path d="m-12-10-12 10 12 10m24-20 12 10-12 10m-7-27-10 34"/>
        </g>
        <g id="dg-check">
            <circle r="11" fill="var(--dg-success)"/>
            <path d="m-5 0 3.5 3.5L5-4" fill="none" stroke="var(--surface)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
        <g id="dg-stop">
            <circle r="11" fill="var(--accent)"/>
            <path d="m-4-4 8 8m0-8-8 8" stroke="var(--surface)" stroke-width="2.4" stroke-linecap="round"/>
        </g>
        <g id="dg-envelope">
            <rect x="-23" y="-15" width="46" height="32" rx="4" fill="url(#dg-orange)"/>
            <path d="m-22 14 18-14h8l18 14" stroke="#d54c06" stroke-width="1.3"/>
            <path d="m-22-13 19 15q3 2 6 0l19-15" stroke="#fff3dc" stroke-width="2.5" stroke-linejoin="round"/>
        </g>
    </defs>
</svg>
