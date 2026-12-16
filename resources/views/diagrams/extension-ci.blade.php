<x-diagram :name="$name" label="A pull request builds a version matrix with supported-version. Compile, unit tests and integration tests run for each version. The coding standard runs once. The results feed into Check Extension Success." toggle="Test the full ecosystem">
    <x-slot:initial>4 checks. The coding standard runs once.</x-slot:initial>
    <x-slot:alternate>16 checks. The coding standard runs once.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $center = $compact ? 175 : 330;
            $matrix = $compact ? 169 : 385;
            $gate = $compact ? 454 : 319;
            $branches = $compact
                ? ['M169 72v5q0 8-8 8H23q-9 0-9 9v24h15', 'M169 72v5q0 8-8 8H23q-9 0-9 9v267q0 9 9 9h6']
                : ['M385 72v12H250q-10 0-10 10v6', 'M385 72v12h165q10 0 10 10v6'];
            $results = $compact
                ? ['M315 118h12q9 0 9 9v285q0 10-10 10H185q-10 0-10 10', 'M315 370h21']
                : ['M240 264v7q0 10 10 10h80v16', 'M560 264v7q0 10-10 10H330'];
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $center * 2 }} {{ $gate + 42 }}" aria-hidden="true">
            <g transform="translate({{ $compact ? 20 : 134 }} 40)">
                <g stroke="var(--orange)" stroke-width="2.8" fill="var(--surface)">
                    <path d="M-9-10V10M9 10V-3Q9-11 1-11H-1m5-5-5 5 5 5" fill="none"/>
                    <circle cx="-9" cy="-11" r="3.5"/>
                    <circle cx="-9" cy="11" r="3.5"/>
                    <circle cx="9" cy="11" r="3.5"/>
                </g>
                <text x="19" y="5" class="left {{ $compact ? 'note' : '' }}">Pull request</text>
                <path d="{{ $compact ? 'M101 0h18' : 'M114 0h92' }}" class="route dash trace"/>
            </g>
            <g transform="translate({{ $matrix }} 40)">
                <use href="#dg-slab" transform="translate(0 11) scale(.8)"/>
                <use href="#dg-mage-os" transform="translate(0 -8) scale(.55)" class="initial"/>
                <use href="#dg-box" transform="translate(0 -8) scale(.69)" class="alternate"/>
                <text x="31" y="-4" class="left mono">supported-version</text>
                <text x="31" y="15" class="left note accent initial">mage-os · 1 version</text>
                <text x="31" y="15" class="left note accent alternate">ecosystem · 5 versions</text>
            </g>

            @foreach (['initial', 'alternate'] as $state)
                @foreach ($branches as $branch)
                    <path d="{{ $branch }}" pathLength="1" class="route ci-branch {{ $state }}"/>
                @endforeach
                @foreach ($results as $result)
                    <path d="{{ $result }}" pathLength="1" class="wire ci-result {{ $state }}"/>
                @endforeach
            @endforeach
            @if ($compact)
                <rect x="34" y="98" width="281" height="218" rx="13" class="panel"/>
                <rect x="34" y="330" width="281" height="80" rx="13" class="panel"/>
                <text x="50" y="122" class="left caption accent">PER VERSION</text>
                <text x="50" y="352" class="left caption">ONCE PER RUN</text>
                <path d="M50 190h249m-249 60h249" stroke="var(--line)"/>
            @else
                <rect x="20" y="105" width="440" height="159" rx="13" class="panel"/>
                <rect x="480" y="105" width="160" height="159" rx="13" class="panel"/>
                <text x="240" y="128" class="caption accent">PER VERSION</text>
                <text x="560" y="128" class="caption">ONCE PER RUN</text>
                <path d="M165 144v101M315 144v101" stroke="var(--line)"/>
            @endif

            @foreach (['Compile', 'Unit tests', 'Integration tests', 'Coding standard'] as $i => $job)
                @php
                    $x = $compact ? 65 : [90, 240, 390, 560][$i];
                    $y = $compact ? [160, 220, 280, 380][$i] : 168;
                @endphp
                <g transform="translate({{ $x }} {{ $y }})" class="ci-job">
                    <g transform="scale({{ $compact ? .75 : 1 }})">
                        @if ($i === 0)
                            <use href="#dg-browser" x="-4" y="-2"/>
                            <use href="#dg-box" transform="translate(18 10) scale(.59)"/>
                        @elseif ($i === 1)
                            <path d="M-7-22V-8L-23 15Q-28 24-17 24H17Q28 24 23 15L7-8V-22Z" fill="url(#dg-face)" stroke="var(--dg-edge)" stroke-width="1.5"/>
                            <path d="M-11 3Q-6 0 0 3T11 3L20 17Q22 21 17 21H-17Q-22 21-20 17Z" fill="url(#dg-orange)"/>
                            <rect x="-11" y="-26" width="22" height="6" rx="3" fill="var(--dg-side)" stroke="var(--dg-edge)"/>
                            <circle cx="-6" cy="13" r="3" fill="#ffdfa7"/>
                            <circle cx="3" cy="9" r="1.8" fill="#fff"/>
                            <circle cx="1" cy="-5" r="2.7" fill="var(--orange)"/>
                        @elseif ($i === 2)
                            <use href="#dg-server" transform="translate(-10 -4) scale(.82)"/>
                            <use href="#dg-db" transform="translate(16 8) scale(.65)"/>
                        @else
                            <use href="#dg-file" x="-5"/>
                            <path d="M19 14l10 10" stroke="var(--icon)" stroke-width="6"/>
                            <circle cx="11" cy="6" r="13" fill="var(--surface)" stroke="var(--orange)" stroke-width="3.5"/>
                            <use href="#dg-code" transform="translate(11 6) scale(.31)"/>
                        @endif
                    </g>
                    <text x="{{ $compact ? 32 : 0 }}" y="{{ $compact ? 5 : 46 }}" class="{{ $compact ? 'left' : '' }}">{{ $job }}</text>
                    <g transform="translate({{ $compact ? '195 0' : '0 71' }}) scale({{ $compact ? .75 : .92 }})">
                        <use href="#dg-check" class="ci-pass initial"/>
                        @if ($i === 3)
                            <use href="#dg-check" class="ci-pass alternate"/>
                        @else
                            @for ($n = -2; $n <= 2; $n++)
                                <use href="#dg-check" x="{{ $n * ($compact ? 24 : 26) }}" class="ci-pass alternate"/>
                            @endfor
                        @endif
                    </g>
                </g>
            @endforeach
            <g transform="translate({{ $center }} {{ $gate }})">
                <rect x="-121" y="-22" width="242" height="44" rx="22" class="panel"/>
                <use href="#dg-check" x="-94" class="ci-pass initial"/>
                <use href="#dg-check" x="-94" class="ci-pass alternate"/>
                <text x="13" y="5" class="success">Check Extension Success</text>
            </g>
        </svg>
    @endforeach
</x-diagram>
