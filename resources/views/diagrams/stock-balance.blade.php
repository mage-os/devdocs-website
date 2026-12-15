<x-diagram :name="$name" label="One SKU starts at zero. Ordering two reserves two, shipping one releases one reservation and cancelling the other releases the last one. At zero, the rows are eligible for cleanup.">
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 175 : 330;
            $gap = $compact ? 111 : 215;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $x * 2 }} 354" aria-hidden="true">
            <text x="{{ $x }}" y="28" class="caption">RESERVATIONS FOR ONE SKU</text>
            @foreach (['Order two', 'Ship one', 'Cancel one'] as $i => $step)
                <g transform="translate({{ $x + ($i - 1) * $gap }} 86)">
                    @switch($i)
                        @case(0)
                            <use href="#dg-box" transform="translate(-16 -10) scale(.71)"/>
                            <use href="#dg-box" transform="translate(12 5) scale(.85)"/>
                            @break
                        @case(1)
                            <path d="M-26-1h36v-14h14l10 14v18h-60Z" fill="var(--dg-side)" stroke="var(--dg-edge)"/>
                            <path d="M14-10h8l6 9H14Z" fill="var(--surface)"/>
                            <use href="#dg-box" transform="translate(-12 -7) scale(.63)"/>
                            <path d="M-36 4h13M-40 10h10" class="wire"/>
                            <circle cx="-13" cy="18" r="6" fill="var(--muted)"/>
                            <circle cx="23" cy="18" r="6" fill="var(--muted)"/>
                            @break
                        @case(2)
                            <use href="#dg-box" transform="scale(.85)"/>
                            <use href="#dg-stop" x="17" y="13"/>
                            @break
                    @endswitch
                    <text y="56">{{ $step }}</text>
                    <text y="87" class="big {{ $i ? 'success' : 'accent' }}">{{ $i ? '+1' : '−2' }}</text>
                </g>
            @endforeach
            <path d="M24 201H{{ $x * 2 - 24 }}" class="line dash"/>
            <text x="24" y="225" class="caption left">RUNNING BALANCE</text>
            <g transform="translate({{ $x }} 0)">
                <path d="M-{{ $gap }} 284h{{ $gap / 2 }}v-21H{{ $gap / 2 }}v-21H{{ $gap }}" class="wire dash trace"/>
                @foreach (['−2','−1','0'] as $i => $total)
                    <g transform="translate({{ ($i - 1) * $gap }} {{ 284 - 21 * $i }})">
                        <circle r="20" class="{{ $i === 2 ? 'hot' : 'panel' }}"/>
                        <text y="5" class="{{ $i === 2 ? 'accent' : '' }}">{{ $total }}</text>
                    </g>
                @endforeach
                <use href="#dg-check" x="-112" y="325"/>
                <text x="12" y="330" class="note success">Balanced rows qualify for cleanup.</text>
            </g>
        </svg>
    @endforeach
</x-diagram>
