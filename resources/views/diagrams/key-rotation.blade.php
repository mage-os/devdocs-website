<x-diagram :name="$name" label="Appending key 1 leaves the existing setting on key 0. New writes use key 1. Re-encrypting the existing setting changes its prefix from 0 to 1. The key positions stay fixed." toggle="Re-encrypt existing setting">
    <x-slot:initial>Each setting uses a different key.</x-slot:initial>
    <x-slot:alternate>Both settings use key 1. Keep key 0 in place.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 175 : 330;
            $gap = $compact ? 82 : 148;
            $r = $compact ? 75 : 126;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $x * 2 }} 316" aria-hidden="true">
            <g transform="translate({{ $x }} 0)">
                <text y="31" class="mono">crypt/key</text>
                <path d="M-{{ $gap + $r }} 26H-55M55 26H{{ $gap + $r }}" class="line dash"/>
                @foreach (['Original key', 'New writes'] as $i => $title)
                    <g transform="translate({{ $i ? $gap : -$gap }} 49)">
                        <rect x="-{{ $r }}" width="{{ 2 * $r }}" height="102" rx="12" class="{{ $i ? 'hot' : 'panel' }}"/>
                        <text y="23" class="caption {{ $i ? 'accent' : '' }}">SLOT {{ $i }}</text>
                        <g transform="translate(0 50)">
                            <path d="M-8-5H22l6 5-7 7-5-5-5 5-4-4-4 3H-8a14 14 0 1 1 0-11Z" fill="{{ $i ? 'url(#dg-orange)' : 'var(--dg-edge)' }}"/>
                            <circle cx="-24" r="4" fill="{{ $i ? 'var(--tint)' : 'var(--surface)' }}"/>
                            <path d="M-6-2H19" stroke="var(--surface)" stroke-width="2" opacity=".8"/>
                        </g>
                        <text y="87" class="{{ $i ? 'accent' : 'muted' }}">{{ $title }}</text>
                    </g>
                @endforeach
                <path d="M-{{ $gap }} 213V157" class="route dash trace initial"/>
                <path d="M-{{ $gap }} 213v-17q0-12 12-12H{{ $gap - 44 }}q12 0 12-12v-15" class="route dash trace alternate"/>
                <path d="M{{ $gap }} 213V157" class="route dash trace"/>
                @foreach (['Existing setting', 'New setting'] as $i => $setting)
                    <g transform="translate({{ $i ? $gap : -$gap }} 214)">
                        <rect x="-{{ $r }}" width="{{ 2 * $r }}" height="81" rx="12" class="panel"/>
                        <text y="26">{{ $setting }}</text>
                        <g transform="translate(-32 54)">
                            <rect x="-11" y="-13" width="22" height="26" rx="6" class="hot"/>
                            @if (!$i)
                                <text y="5" class="mono accent initial">0</text>
                            @endif
                            <text y="5" class="mono accent {{ $i ? '' : 'alternate' }}">1</text>
                            <text x="15" y="5" class="left mono muted">:3:••••</text>
                        </g>
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
