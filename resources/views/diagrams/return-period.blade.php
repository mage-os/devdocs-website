<x-diagram :name="$name" label="Two units on one order line. One shipped on day zero and can be returned within 30 days, or indefinitely with a zero return period. The other was refunded before shipment and stays excluded.">
    <x-slot:controls>
        <label><input type="checkbox" role="switch" class="advance"> Advance to day 31</label>
        <label><input type="checkbox" role="switch" class="unlimited"> No time limit</label>
        <span aria-live="polite">
            <span class="eligible">1 unit can be returned.</span>
            <span class="expired">Neither unit can be returned.</span>
        </span>
    </x-slot:controls>
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 175 : 330;
            $gap = $compact ? 82 : 150;
            $track = $compact ? 272 : 520;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $x * 2 }} 359" aria-hidden="true">
            <g transform="translate({{ $x }} 0)">
                <text y="29" class="caption">ONE ORDER LINE · TWO UNITS</text>
                <path d="M0 39v5q0 8-8 8h-{{ $gap - 16 }}q-8 0-8 8v8M0 44q0 8 8 8h{{ $gap - 16 }}q8 0 8 8v8" class="line dash trace"/>
                <g transform="translate(-{{ $gap }} 108)">
                    <ellipse cy="28" rx="45" ry="7" fill="var(--dg-shadow)" opacity=".55"/>
                    <g class="shipped">
                        <use href="#dg-box" transform="translate(-6 -3) scale(1.16)"/>
                        <use href="#dg-clock" transform="translate(24 9) scale(.74)"/>
                    </g>
                    <text y="61">Shipped</text>
                    <text y="81" class="note">On day 0</text>
                    <g class="eligible">
                        <use href="#dg-check" x="-43" y="106"/>
                        <text x="12" y="111" class="success">Eligible</text>
                    </g>
                    <g class="expired">
                        <use href="#dg-stop" x="-43" y="106"/>
                        <text x="12" y="111" class="accent">Expired</text>
                    </g>
                </g>
                <g transform="translate({{ $gap }} 108)">
                    <ellipse cy="28" rx="45" ry="7" fill="var(--dg-shadow)" opacity=".55"/>
                    <use href="#dg-box" transform="translate(-6 -3) scale(1.16)" opacity=".5"/>
                    <g transform="translate(24 10)">
                        <circle cy="3" r="18" fill="var(--dg-shadow)" stroke="var(--dg-edge)"/>
                        <circle r="18" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
                        <path d="M-8-5h10a7 7 0 1 1 0 14h-5M-3-10l-5 5 5 5" stroke="var(--orange)" stroke-width="2.8"/>
                    </g>
                    <text y="61">Refunded</text>
                    <text y="81" class="note">Before shipment</text>
                    <use href="#dg-stop" x="-48" y="106"/>
                    <text x="12" y="111" class="muted">Excluded</text>
                </g>
                <path d="M-{{ $x - 22 }} 241h{{ $x * 2 - 44 }}" class="line dash"/>
            </g>
            <g transform="translate({{ $x - $track / 2 }} 303)">
                <text y="-30" class="caption left">SINCE SHIPMENT</text>
                <text x="{{ $track }}" y="-30" class="right mono limited">30-day limit</text>
                <text x="{{ $track }}" y="-30" class="right mono unbounded">No deadline</text>
                <path d="M0 0H{{ $track }}" stroke="var(--dg-shadow)" stroke-width="8"/>
                <path d="M0 0H{{ $track * .75 }}" stroke="var(--orange)" stroke-width="8"/>
                <path d="M{{ $track * .75 }} 0H{{ $track }}" class="unbounded" stroke="var(--orange)" stroke-width="8"/>
                <path d="M{{ $track * .75 }}-10V10" class="limited" stroke="var(--icon)" stroke-width="2"/>
                <text x="-5" y="32" class="note">Day 0</text>
                <text x="{{ $track }}" y="32" class="note">Day 40</text>
                @foreach ([7, 31] as $day)
                    <g transform="translate({{ $track * $day / 40 }} 0)" class="{{ $day === 7 ? 'early' : 'late' }}">
                        <circle r="7" fill="var(--surface)" stroke="var(--ink)" stroke-width="3"/>
                        <text y="32">Day {{ $day }}</text>
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
