<x-diagram :name="$name" label="Configuration, whitelists, rendered templates and controllers contribute to one policy. Report-only logs violations. Enforcement blocks the disallowed resource." toggle="Enforce policy">
    <x-slot:initial>The browser reports a violation and permits the load.</x-slot:initial>
    <x-slot:alternate>The browser blocks the disallowed resource.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 404' : '0 0 660 330' }}" aria-hidden="true">
            @foreach ([['Configuration','server'], ['Whitelists','file'], ['Templates','browser'], ['Controllers','code']] as $i => [$source,$icon])
                @php
                    $x = $compact ? 92 + $i % 2 * 166 : 87 + $i * 162;
                    $y = $compact ? 46 + intdiv($i, 2) * 90 : 54;
                @endphp
                <g transform="translate({{ $x }} {{ $y }})">
                    <use href="#dg-{{ $icon }}" transform="scale(.82)"/>
                    <text y="44">{{ $source }}</text>
                </g>
                @if (! $compact)
                    <path d="M{{ $x }} 110v12q0 12 {{ $i < 2 ? 12 : -12 }} 12H330" class="line"/>
                @endif
            @endforeach
            @if ($compact)
                <path d="M131 46h13q11 0 11 11v146M219 46h-13q-11 0-11 11v146M131 136h24M219 136h-24" class="line"/>
            @endif
            <g transform="translate({{ $compact ? '175 236' : '330 164' }})">
                <path d="{{ $compact ? 'M-20-33h40M0-33v21' : 'M0-30v18' }}" class="route dash trace"/>
                <rect x="-115" y="-8" width="230" height="48" rx="11" class="panel"/>
                <text y="21">Merge by directive</text>
                <path d="M0 41v23" class="route"/>
                <rect x="{{ $compact ? -163 : -233 }}" y="70" width="{{ $compact ? 326 : 466 }}" height="76" rx="12" class="hot"/>
                @if (! $compact)
                    <g transform="translate(-185 108)">
                        <path d="M0-24 21-16v14Q21 13 0 26-21 13-21-2v-14Z" fill="url(#dg-orange)"/>
                        <path d="M0-12V5M0 12v.2" stroke="white" stroke-width="4"/>
                    </g>
                @endif
                <g transform="translate({{ $compact ? 0 : 20 }} 0)">
                    <text y="98" class="caption accent">RESPONSE HEADER</text>
                    <text y="124" class="mono initial">Content-Security-Policy-Report-Only</text>
                    <text y="124" class="mono alternate">Content-Security-Policy</text>
                </g>
            </g>
        </svg>
    @endforeach
</x-diagram>
