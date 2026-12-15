<x-diagram :name="$name" label="Check what renders on Hyvä and whether it needs Luma assets. Add a Hyvä view to a module you maintain, or use a compatibility module for a third-party extension.">
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 101 : 181;
            $outcome = $compact ? 280 : 509;
            $w = $compact ? 350 : 660;
            $half = $compact ? 88 : 130;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $w }} 387" aria-hidden="true">
            @foreach ([['Renders on a','Hyvä page?'], ['Requires','Luma assets?'], ['Do you maintain','the module?']] as $i => [$first,$second])
                <g transform="translate({{ $x }} {{ 52 + $i * 98 }})">
                    <rect x="-{{ $half }}" y="-31" width="{{ $half * 2 }}" height="62" rx="12" class="panel"/>
                    @if (! $compact)
                        <use href="#dg-{{ ['browser','code','box'][$i] }}" transform="translate(-85 0) scale(.74)"/>
                    @endif
                    <text x="{{ $compact ? 0 : 26 }}" y="-4">{{ $first }}</text>
                    <text x="{{ $compact ? 0 : 26 }}" y="15">{{ $second }}</text>
                    <path d="M0 32v29" class="route"/>
                    <text x="12" y="51" class="note left accent">Yes</text>
                    <path d="M{{ $half + 1 }} 0H{{ $outcome - $x - ($compact ? 59 : 94) }}" class="link"/>
                    <text x="{{ $half + ($compact ? 16 : 43) }}" y="-9" class="note">No</text>
                </g>
            @endforeach
            @foreach ([['No change','needed'], ['Check existing','output'], ['Compatibility','module']] as $i => [$a,$b])
                <g transform="translate({{ $outcome }} {{ 52 + $i * 98 }})">
                    <text y="-4" class="muted">{{ $a }}</text>
                    <text y="15" class="muted">{{ $b }}</text>
                </g>
            @endforeach
            <rect x="{{ $x - $half }}" y="313" width="{{ $half * 2 }}" height="55" rx="11" class="hot"/>
            <text x="{{ $x }}" y="346" class="accent">Ship a Hyvä view</text>
            <g transform="translate({{ $outcome }} 342)">
                <path d="M-50 17-22-21 6 17Z" fill="var(--dg-side)" stroke="var(--dg-edge)"/>
                <path d="M-25 17 7-30 41 17Z" fill="url(#dg-orange)"/>
                <path d="M7-30 41 17H16Z" fill="#dc510d"/>
                <path d="M-6-11 7-30 21-10 9-14 3-9Z" fill="#fff5df"/>
                <circle cx="34" cy="-19" r="6" fill="#ffb356"/>
                <path d="M-53 17H53M-38 23h18" class="line"/>
            </g>
        </svg>
    @endforeach
</x-diagram>
