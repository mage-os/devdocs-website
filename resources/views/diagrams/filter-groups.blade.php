<x-diagram :name="$name" label="The SKU group accepts shirts or hoodies and excludes the mug. Adding the active group also excludes the inactive shirt, leaving SHIRT-A and HOODIE-B." toggle="Require active items">
    <x-slot:initial>Three SKUs match, including the inactive shirt.</x-slot:initial>
    <x-slot:alternate>Only SHIRT-A and HOODIE-B match both groups.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $center = $compact ? 175 : 330;
            $step = $compact ? 82 : 150;
            $half = $compact ? 38 : 65;
            $edge = $step * 1.5 + $half;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ 2 * $center }} 367" aria-hidden="true">
            <g transform="translate({{ $center }} 0)">
                <rect x="-{{ $edge }}" y="143" width="{{ 2 * $edge }}" height="69" rx="10" class="panel"/>
                <text x="{{ 14 - $edge }}" y="167" class="left mono">addFilters()</text>
                <text x="{{ $edge - 14 }}" y="167" class="right mono">SHIRT-% <tspan class="accent">OR</tspan> HOODIE-%</text>

                <rect x="-{{ $edge }}" y="250" width="{{ 2 * $edge }}" height="40" rx="10" class="line dash initial"/>
                <rect x="-{{ $edge }}" y="250" width="{{ 2 * $edge }}" height="40" rx="10" class="hot alternate"/>
                <text y="235" class="caption initial">AND · OFF</text>
                <text y="235" class="caption accent alternate">AND</text>
                <text x="{{ 14 - $edge }}" y="275" class="left mono">addFilter()</text>
                <text x="{{ $edge - 14 }}" y="275" class="right mono">is_active = 1</text>

                @foreach ([['shirt', 'SHIRT-A'], ['hoodie', 'HOODIE-B'], ['shirt', 'SHIRT-C'], ['mug', 'MUG-D']] as $i => [$icon, $sku])
                    <g transform="translate({{ ($i - 1.5) * $step }} 0)">
                        <rect x="-{{ $half }}" y="18" width="{{ 2 * $half }}" height="96" rx="10" class="panel"/>
                        <use href="#dg-{{ $icon }}" transform="translate(0 46) scale(.8)" @class(['skipped' => $i === 2])/>
                        <text y="83" class="mono">{{ $sku }}</text>
                        <text y="102" class="note {{ $i === 2 ? 'accent' : '' }}">{{ $i === 2 ? 'Inactive' : 'Active' }}</text>
                        <path d="M0 119v19" class="link"/>
                        <use href="#dg-{{ $i === 3 ? 'stop' : 'check' }}" y="192"/>
                        @if ($i === 3)
                            <path d="M0 217v13m-7 0h14" class="line"/>
                            <text y="338" class="note">Wrong SKU</text>
                        @else
                            <path d="M0 217v28M0 295v20" class="line dash initial"/>
                            <path d="M0 217v28" class="route dash trace alternate"/>
                            <path d="M0 295v20" class="route alternate"/>
                            <text y="338" @class(['success', 'initial' => $i === 2])>Match</text>
                            @if ($i === 2)
                                <text y="338" class="note accent alternate">Inactive</text>
                            @endif
                        @endif
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
