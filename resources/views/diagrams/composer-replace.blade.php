<x-diagram :name="$name" label="Mage-OS module-catalog 4.2.0 replaces Magento module-catalog 104.0.9. This satisfies ^104.0. Raising the minimum to 104.0.10 excludes that replacement." toggle="Require ^104.0.10">
    <x-slot:initial>104.0.9 falls within the accepted range.</x-slot:initial>
    <x-slot:alternate>104.0.9 is one patch below the minimum.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 175 : 330;
            $unit = $compact ? 22 : 44;
            $axis = $compact ? 324 : 237;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $x * 2 }} {{ $axis + 88 }}" aria-hidden="true">
            @foreach (['mage-os/module-catalog', 'magento/module-catalog'] as $i => $package)
                <g transform="translate({{ $compact ? $x : 164 + $i * 332 }} {{ $compact ? 56 + $i * 119 : 65 }})">
                    <rect x="-136" y="-38" width="272" height="76" rx="12" class="{{ $i ? 'hot' : 'panel' }}"/>
                    @if ($i)
                        <use href="#dg-file" transform="translate(-94 0) scale(.8)"/>
                    @else
                        <use href="#dg-mage-os" transform="translate(-94 0) scale(.7)"/>
                    @endif
                    <text x="27" y="-8" class="mono">{{ $package }}</text>
                    <text x="27" y="21" class="big {{ $i ? 'accent' : '' }}">{{ $i ? '104.0.9' : '4.2.0' }}</text>
                </g>
            @endforeach
            @if ($compact)
                <path d="M81 98v34" class="route dash trace"/>
                <text x="175" y="120" class="note">replaces</text>
            @else
                <path d="M304 65h52" class="route dash trace"/>
                <text x="330" y="49" class="note">replaces</text>
            @endif
            <g transform="translate({{ $x - $unit * 6 }} {{ $axis }})">
                <text y="-66" class="left caption">EXTENSION REQUIRES</text>
                <text x="{{ 12 * $unit }}" y="-65" class="right mono initial">^104.0</text>
                <text x="{{ 12 * $unit }}" y="-65" class="right mono alternate">^104.0.10</text>
                <path d="M0 0H{{ $unit * 12 }}" stroke="var(--dg-shadow)" stroke-width="9"/>
                <path d="M0 0H{{ $unit * 12 }}" pathLength="12" stroke-dasharray="12" class="accepted-range" stroke="var(--orange)" stroke-width="9"/>
                <path d="M{{ $unit * 12 - 6 }}-8l8 8-8 8" stroke="var(--orange)" stroke-width="5"/>
                @for ($patch = 0; $patch <= 11; $patch++)
                    <path d="M{{ $unit * $patch }}-4v8" stroke="var(--surface)" stroke-width="1.5"/>
                @endfor
                <g transform="translate({{ $unit * 9 }} 0)">
                    <text y="-27" class="mono">104.0.9</text>
                    <path d="M-5-20h10l-5 6Z" fill="var(--ink)"/>
                    <use href="#dg-check" class="initial"/>
                    <use href="#dg-stop" class="alternate"/>
                </g>
                @foreach ([0, 10] as $patch)
                    <g transform="translate({{ $unit * $patch }} 0)" class="{{ $patch ? 'alternate' : 'initial' }}">
                        <path d="M0-10v27" stroke="var(--ink)" stroke-width="2.5"/>
                        <text y="38" class="mono">{{ $patch ? '104.0.10' : '104.0.0' }}</text>
                        <text y="61" class="note">Minimum</text>
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
