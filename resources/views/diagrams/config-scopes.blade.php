<x-diagram :name="$name" label="The store group belongs in the shop hierarchy. Settings for docs_fr fall back to the base website, the default scope and finally the module default.">
    @foreach ([false, true] as $compact)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 494' : '0 0 660 351' }}" aria-hidden="true">
            <g transform="translate({{ $compact ? 20 : 32 }} 28)">
                <text x="0" y="5" class="caption left">SHOP HIERARCHY</text>
                @if ($compact)
                    <path d="M37 67H272" class="line"/>
                    @foreach ([['shop', 'Website', 'base'], ['folder', 'Store group', ''], ['browser', 'Store view', 'docs_fr']] as $i => [$icon, $title, $value])
                        <g transform="translate({{ 37 + $i * 118 }} 67)">
                            <use href="#dg-{{ $icon }}" transform="scale(.85)"/>
                            <text y="44">{{ $title }}</text>
                            <text y="64" class="mono muted">{{ $value }}</text>
                        </g>
                    @endforeach
                    <path d="M0 151h310" class="line dash"/>
                @else
                    <path d="M33 92v47q0 10 10 10M67 176v51q0 10 10 10" class="line"/>
                    @foreach ([['shop', 'Website', 'base'], ['folder', 'Store group', 'main_website_store'], ['browser', 'Store view', 'docs_fr']] as $i => [$icon, $title, $value])
                        <g transform="translate({{ 33 + $i * 34 }} {{ 61 + $i * 88 }})">
                            <use href="#dg-{{ $icon }}" transform="scale(.9)"/>
                            <text x="42" y="-3" class="left">{{ $title }}</text>
                            <text x="42" y="18" class="mono muted left">{{ $value }}</text>
                        </g>
                    @endforeach
                    <path d="M286 0v292" class="line dash"/>
                @endif
            </g>
            <g transform="translate({{ $compact ? '24 206' : '355 28' }})">
                <text y="5" class="caption left">LOOKUP ORDER</text>
                <path d="M16 48v181" class="wire dash trace"/>
                @foreach ([['Store view', 'docs_fr'], ['Website', 'base'], ['Default scope', 'default'], ['Module', 'etc/config.xml']] as $i => [$title, $value])
                    <g transform="translate(0 {{ 46 + $i * 57 }})">
                        <circle cx="16" r="15" fill="{{ $i ? 'var(--surface)' : 'var(--tint)' }}" stroke="var(--orange)"/>
                        <text x="16" y="5" class="accent">{{ $i + 1 }}</text>
                        <text x="44" y="5" class="left">{{ $title }}</text>
                        <text x="{{ $compact ? 298 : 273 }}" y="5" class="right mono muted">{{ $value }}</text>
                    </g>
                @endforeach
                <text x="0" y="265" class="left note accent">Stop at the first defined value.</text>
            </g>
        </svg>
    @endforeach
</x-diagram>
