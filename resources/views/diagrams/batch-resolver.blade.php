<x-diagram :name="$name" label="Four product requests share one query for units sold in the last 30 days. The resolver matches each count to its request by product ID. Product 47 has no row, so the resolver supplies zero.">
    @foreach ([false, true] as $compact)
        @php
            $center = $compact ? 175 : 330;
            $step = $compact ? 82 : 150;
            $half = $compact ? 36 : 62;
            $edge = $step * 1.5 + $half;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ 2 * $center }} 391" aria-hidden="true">
            <g transform="translate({{ $center }} 0)">
                <text x="-{{ $edge }}" y="28" class="caption left">FOUR REQUESTS</text>
                <text x="{{ $edge }}" y="28" class="mono muted right">vendor_units_sold</text>
                <path d="M0 135v19" class="route"/>
                <rect x="-{{ $edge }}" y="159" width="{{ 2 * $edge }}" height="102" rx="12" class="panel"/>
                <use href="#dg-db" transform="translate(-96 191) scale(.71)"/>
                <text x="-64" y="187" class="left">One query · last 30 days</text>
                <text x="-64" y="208" class="left mono muted">GROUP BY product_id</text>
                <path d="M-{{ $edge }} 225H{{ $edge }}" class="line"/>

                @foreach ([[21, 'shirt', 12], [34, 'hoodie', 8], [47, 'mug', null], [62, 'box', 5]] as $i => [$id, $icon, $units])
                    @php($x = ($i - 1.5) * $step)
                    <g transform="translate({{ $x }} 0)">
                        <rect x="-{{ $half }}" y="42" width="{{ 2 * $half }}" height="72" rx="10" class="panel"/>
                        <use href="#dg-{{ $icon }}" transform="translate(0 68) scale(.72)"/>
                        <text y="102" class="mono">#{{ $id }}</text>
                        @if ($i === 0 || $i === 3)
                            <path d="M0 115v10q0 10 {{ $x < 0 ? 10 : -10 }} 10H{{ -$x }}" class="wire dash trace"/>
                        @else
                            <path d="M0 115v20" class="wire"/>
                            <circle cy="135" r="2.5" fill="var(--orange)"/>
                        @endif
                        <text y="248" class="{{ $units === null ? 'note accent' : 'mono' }}">{{ $units ?? 'No row' }}</text>
                        <path d="M0 265v24" class="{{ $units === null ? 'route dash trace' : 'link' }}"/>
                        <rect x="-{{ $half }}" y="294" width="{{ 2 * $half }}" height="62" rx="10" class="{{ $units === null ? 'hot' : 'panel' }}"/>
                        <text y="315" class="mono muted">#{{ $id }}</text>
                        <text y="343" class="big {{ $units === null ? 'accent' : 'success' }}">{{ $units ?? 0 }}</text>
                    </g>
                @endforeach
                <text y="378" class="note"><tspan class="mono">addResponse()</tspan> pairs each request with a count.</text>
            </g>
        </svg>
    @endforeach
</x-diagram>
