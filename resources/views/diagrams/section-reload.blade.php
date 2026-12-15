<x-diagram :name="$name" label="A jQuery cart POST invalidates greeting via sections.xml. Customer data reloads the section, updates local storage and refreshes the greeting inside the cached page.">
    @foreach ([false, true] as $compact)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 462' : '0 0 660 332' }}" aria-hidden="true">
            @foreach ([['Cart POST', 'checkout/cart/add'], ['Invalidate greeting', 'sections.xml'], ['Reload sections', 'customer/section/load'], ['Store and notify', 'local storage']] as $i => [$title,$detail])
                <g transform="translate({{ $compact ? '56 '.(52 + 80 * $i) : (85 + 163 * $i).' 58' }})">
                    @switch($i)
                        @case(0)
                            <path d="M-25-20h7l8 29h25l7-21h-37" fill="url(#dg-orange)" stroke="#da560c" stroke-width="2"/>
                            <path d="M-19-2h31M-17 3H8" stroke="var(--surface)" stroke-width="2.4"/>
                            <circle cx="-6" cy="17" r="4" fill="var(--muted)"/>
                            <circle cx="12" cy="17" r="4" fill="var(--muted)"/>
                            @break
                        @case(1)
                            <use href="#dg-file"/>
                            <use href="#dg-stop" x="17" y="14"/>
                            @break
                        @case(2)
                            <use href="#dg-server"/>
                            @break
                        @case(3)
                            <use href="#dg-db"/>
                            <use href="#dg-check" x="19" y="15"/>
                            @break
                    @endswitch
                    <g transform="{{ $compact ? 'translate(50 -3)' : 'translate(0 56)' }}">
                        <text @class(['left' => $compact])>{{ $title }}</text>
                        <text y="21" class="note {{ $compact ? 'left' : '' }}">{{ $detail }}</text>
                    </g>
                    @if ($i < 3)
                        <path d="{{ $compact ? 'M0 32v15' : 'M38 0h87' }}" class="route dash trace"/>
                    @endif
                </g>
            @endforeach
            <g transform="{{ $compact ? 'translate(175 391)' : 'translate(330 242)' }}">
                @php($r = $compact ? 155 : 286)
                <rect x="-{{ $r }}" y="-48" width="{{ $r * 2 }}" height="96" rx="10" class="panel"/>
                <circle cx="{{ 16 - $r }}" cy="-34" r="3" fill="var(--orange)"/>
                <circle cx="{{ 26 - $r }}" cy="-34" r="3" fill="var(--dg-edge)"/>
                <path d="M-{{ $r }}-20H{{ $r }}" class="line"/>
                <text y="-30" class="caption">SAME CACHED PAGE</text>
                <text y="1" class="note">Amount left for free shipping</text>
                <text y="31" x="-24" class="right muted" text-decoration="line-through">$100.00</text>
                <path d="M-13 25H13" class="route"/>
                <text y="31" x="25" class="left accent">$92.78</text>
            </g>
            <path d="{{ $compact ? 'M56 324v14' : 'M574 148v40' }}" class="route"/>
        </svg>
    @endforeach
</x-diagram>
