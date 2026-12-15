<x-diagram :name="$name" label="The current symlink moves from the old to the new release. Both point to the same shared files. Back up the database before upgrading it." toggle="Switch symlink">
    <x-slot:initial>The old release is live.</x-slot:initial>
    <x-slot:alternate>New release live. A database rollback needs the dump.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 444' : '0 0 660 334' }}" aria-hidden="true">
            @if ($compact)
                <text x="175" y="33" class="mono">current</text>
                <path d="M175 46v8q0 10-10 10H93q-10 0-10 10v12" class="route initial"/>
                <path d="M175 46v8q0 10 10 10h72q10 0 10 10v12" class="route alternate"/>
                <path d="M83 171v27M267 171v27" class="link dash"/>
            @else
                <use href="#dg-browser" x="85" y="102"/>
                <text x="85" y="149" class="mono">current</text>
                <path d="M126 102h25q14 0 14-14V68q0-12 12-12h25" class="route initial"/>
                <path d="M126 102h25q14 0 14 14v46q0 12 12 12h25" class="route alternate"/>
                <path d="M359 56h34q10 0 10 10v29q0 10 10 10h20M359 174h34q10 0 10-10v-29q0-10 10-10h20" class="line dash"/>
            @endif
            @foreach (['Old release', 'New release'] as $i => $title)
                <g transform="translate({{ $compact ? (83 + 184 * $i).' 132' : '277 '.(56 + 118 * $i) }})">
                    <rect x="-68" y="-40" width="136" height="80" rx="12" class="panel"/>
                    <rect x="-68" y="-40" width="136" height="80" rx="12" class="hot {{ $i ? 'alternate' : 'initial' }}"/>
                    <use href="#dg-folder" transform="translate(0 -11) scale(.8)"/>
                    <text y="26">{{ $title }}</text>
                    <use href="#dg-check" x="57" y="-30" class="{{ $i ? 'alternate' : 'initial' }}"/>
                </g>
            @endforeach
            <g transform="translate({{ $compact ? '175 262' : '535 115' }})">
                <rect x="{{ $compact ? -155 : -94 }}" y="-58" width="{{ $compact ? 310 : 188 }}" height="119" rx="12" class="panel"/>
                <text y="-30" class="caption">SHARED FILES</text>
                <text y="-4" class="mono">app/etc/env.php</text>
                <text y="18" class="mono">pub/media</text>
                <text y="40" class="mono">var</text>
            </g>
            <g transform="translate({{ $compact ? '0 347' : '0 239' }})">
                <path d="M20 0H{{ $compact ? 330 : 640 }}" class="line dash"/>
                @foreach ([['db','Back up'],['server','Upgrade DB'],['folder','Switch link']] as $i => [$icon,$step])
                    <g transform="translate({{ $compact ? 59 + 116 * $i : 123 + 207 * $i }} 37)">
                        <use href="#dg-{{ $icon }}" transform="scale(.7)"/>
                        <text y="40">{{ $step }}</text>
                        @if ($i < 2)
                            <path d="M31 0H{{ $compact ? 85 : 176 }}" class="route dash trace"/>
                        @endif
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
