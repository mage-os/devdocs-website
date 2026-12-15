<x-diagram :name="$name" label="Both layout trees contain the promo banner. A container renders it automatically. Under a block, the banner only appears when the parent template outputs getChildHtml()." toggle="Output getChildHtml()">
    <x-slot:initial>Only the container shows the banner.</x-slot:initial>
    <x-slot:alternate>Both pages now show the banner.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $tree = $compact ? 27 : 52;
            $shop = $compact ? 205 : 364;
            $width = $compact ? 132 : 264;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $compact ? 350 : 660 }} 344" aria-hidden="true">
            <text x="{{ $compact ? 16 : 32 }}" y="29" class="caption left">LAYOUT TREE</text>
            <text x="{{ $shop }}" y="29" class="caption left">STOREFRONT</text>
            <path d="M{{ $compact ? 16 : 32 }} 186h{{ $compact ? 318 : 596 }}" class="line dash"/>
            @foreach (['Container', 'Parent block'] as $i => $parent)
                <g transform="translate(0 {{ 48 + 154 * $i }})">
                    <g transform="translate({{ $tree }} 28)">
                        @if ($i)
                            <use href="#dg-file" transform="scale(.68)"/>
                        @else
                            <rect x="-14" y="-15" width="28" height="30" rx="4" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
                            <rect x="-9" y="-10" width="18" height="8" rx="2" fill="url(#dg-orange)"/>
                            <rect x="-9" y="2" width="18" height="8" rx="2" fill="var(--dg-shadow)"/>
                        @endif
                        <text x="25" y="-3" class="left">{{ $parent }}</text>
                        @if ($i)
                            <text x="25" y="18" class="left note initial">No template call</text>
                            <text x="25" y="18" class="left mono accent alternate">getChildHtml()</text>
                        @else
                            <text x="25" y="18" class="left note">Renders all children</text>
                        @endif
                        <path d="M0 26v28q0 8 8 8h7" class="line"/>
                        <use href="#dg-box" transform="translate(33 62) scale(.53)"/>
                        <text x="56" y="67" class="left {{ $compact ? 'note' : 'mono' }}">{{ $compact ? 'Promo banner' : 'vendor.promo.banner' }}</text>
                    </g>
                    <g transform="translate({{ $shop }} 0)">
                        <path d="M-{{ $compact ? 30 : 96 }} 90H-25q9 0 9-9V59q0-9 10-9" class="route dash trace {{ $i ? 'alternate' : '' }}"/>
                        @if ($i)
                            <g class="initial">
                                <path d="M-{{ $compact ? 30 : 96 }} 90H-25q9 0 9-9V60" class="line dash"/>
                                <use href="#dg-stop" x="-16" y="50"/>
                            </g>
                        @endif
                        <rect y="3" width="{{ $width }}" height="119" rx="10" fill="var(--dg-shadow)"/>
                        <rect width="{{ $width }}" height="119" rx="10" class="panel"/>
                        <circle cx="13" cy="12" r="2.6" fill="var(--orange)"/>
                        <circle cx="22" cy="12" r="2.6" fill="var(--dg-edge)"/>
                        <circle cx="31" cy="12" r="2.6" fill="var(--dg-edge)"/>
                        <path d="M0 24h{{ $width }}m-24-15h11m-11 5h11" class="line"/>
                        <g transform="translate({{ $width / 2 }} 50)" @class(['alternate' => $i])>
                            <rect x="{{ 8 - $width / 2 }}" y="-17" width="{{ $width - 16 }}" height="34" rx="5" class="hot"/>
                            <use href="#dg-box" transform="translate({{ $compact ? -44 : -57 }} 0) scale(.42)"/>
                            <text x="14" y="5" class="accent {{ $compact ? 'note' : '' }}">Free shipping</text>
                        </g>
                        @foreach (range(0, $compact ? 1 : 2) as $column)
                            <g transform="translate({{ 9 + $column * ($compact ? 60 : 84) }} 0)">
                                @if ($i)
                                    <rect y="33" width="{{ $compact ? 54 : 78 }}" height="63" rx="4" fill="var(--dg-side)" class="initial"/>
                                @endif
                                <rect y="75" width="{{ $compact ? 54 : 78 }}" height="21" rx="4" fill="var(--dg-side)"/>
                                <path d="M2 104h{{ $compact ? 35 : 52 }}" stroke="var(--dg-edge)" stroke-width="4"/>
                            </g>
                        @endforeach
                    </g>
                </g>
            @endforeach
        </svg>
    @endforeach
</x-diagram>
