<x-diagram :name="$name" label="The Admin sends a prompt to the provider. A read can run immediately. A proposed write waits for a decision in the browser. Only approved changes run." toggle="Approve write">
    <x-slot:initial>The proposed change is waiting for confirmation.</x-slot:initial>
    <x-slot:alternate>Mage-OS runs the change and returns the result.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 175 : 330;
            $gap = $compact ? 132 : 248;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $x * 2 }} 432" aria-hidden="true">
            @foreach (['Browser', 'Admin', 'Provider'] as $i => $label)
                <g transform="translate({{ $x + ($i - 1) * $gap }} 43)">
                    @if ($i === 2)
                        <path d="M-23 11a11 11 0 0 1 4-21 18 18 0 0 1 35-1A12 12 0 0 1 21 13h-43Z" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
                        <path d="M0-18Q0-3 13-3 0-3 0 12 0-3-13-3 0-3 0-18" fill="url(#dg-orange)"/>
                    @elseif ($i === 1)
                        <use href="#dg-mage-os" transform="scale(.85)"/>
                    @else
                        <use href="#dg-browser" transform="scale(.78)"/>
                    @endif
                    <text y="44">{{ $label }}</text>
                    <path d="M0 58V368" class="line dash"/>
                </g>
            @endforeach
            <g transform="translate({{ $x }} 0)">
                @foreach ([
                    [-1, 0, 'Message'], [0, 1, 'Prompt + tools'], [1, 0, 'Tool calls'],
                    [0, 1, 'Read result'], [0, -1, 'Propose write'], [-1, 0, 'Allow'], [0, 1, 'Write result']
                ] as $i => [$from,$to,$label])
                    <g transform="translate(0 {{ 129 + 44 * $i }})" @class(['alternate' => $i > 4])>
                        <text class="note" x="{{ ($from + $to) * $gap / 2 }}" y="-9">{{ $label }}</text>
                        <path d="M{{ $from * $gap }} 0H{{ $to * $gap }}" class="route {{ $i === 1 ? 'dash trace' : '' }}"/>
                        <circle cx="{{ $from * $gap }}" r="3" fill="var(--orange)"/>
                    </g>
                @endforeach
                <g class="initial">
                    <use href="#dg-clock" transform="translate({{ -$gap / 2 }} 351) scale(.8)"/>
                    <text x="{{ -$gap / 2 }}" y="396" class="note">Review changes</text>
                </g>
                <g transform="translate({{ $gap / 2 }} 324)">
                    <rect x="-53" y="-18" width="106" height="36" rx="9" class="hot"/>
                    <text y="5" class="accent initial">Waiting</text>
                    <text y="5" class="accent alternate">Approved</text>
                </g>
            </g>
        </svg>
    @endforeach
</x-diagram>
