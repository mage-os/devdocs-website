<x-diagram :name="$name" label="A child theme’s list.phtml ends the template lookup. Layout updates merge in the other direction. The module puts copyright in the footer, Luma moves it to before.body.end and the child theme moves it back.">
    @foreach ([false, true] as $compact)
        @php($gap = $compact ? 73 : 88)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 552' : '0 0 660 321' }}" aria-hidden="true">
            <path d="{{ $compact ? 'M20 276h310' : 'M330 24v273' }}" class="line dash"/>
            <g transform="translate({{ $compact ? 25 : 16 }} 0)">
                <text x="12" y="33" class="caption left">TEMPLATE LOOKUP</text>
                <text x="288" y="33" class="mono right">list.phtml</text>
                @foreach (['Child theme', 'Parent themes', 'Module'] as $i => $theme)
                    <g transform="translate(0 {{ 81 + $gap * $i }})">
                        @if ($i)
                            <rect x="4" y="-28" width="292" height="56" rx="9" stroke="var(--dg-edge)" class="dash"/>
                        @else
                            <rect x="4" y="-28" width="292" height="56" rx="9" class="hot"/>
                            <use href="#dg-check" x="269"/>
                        @endif
                        <use href="#dg-file" transform="translate(40 0) scale(.73)" opacity="{{ $i ? .45 : 1 }}"/>
                        <text x="76" y="-4" class="left {{ $i ? 'muted' : '' }}">{{ $theme }}</text>
                        <text x="76" y="16" class="left note {{ $i ? '' : 'accent' }}">{{ $i ? 'Skipped' : 'Found list.phtml here' }}</text>
                    </g>
                @endforeach
            </g>
            <g transform="translate({{ $compact ? '25 276' : '344 0' }})">
                <text x="12" y="33" class="caption left">LAYOUT MERGE</text>
                <text x="288" y="33" class="mono right">default.xml</text>
                @foreach ([['Module', 'Adds copyright to footer'], ['Luma', 'Moves it to before.body.end'], ['Child theme', 'Moves it back to footer']] as $i => [$theme, $change])
                    <g transform="translate(0 {{ 81 + $gap * $i }})">
                        <g transform="translate(40 0)">
                            <rect x="-31" y="-26" width="62" height="52" rx="5" class="panel"/>
                            <path d="M-23-18h46M-23-12H3" stroke="var(--dg-edge)" stroke-width="3"/>
                            <rect x="-26" y="-5" width="52" height="16" rx="2" fill="var(--dg-side)"/>
                            <path d="M-21 1H-5M-21 6H2" class="line"/>
                            <g transform="translate({{ $i === 1 ? '0 19' : '16 3' }})">
                                <circle r="6.5" fill="url(#dg-orange)"/>
                                <path d="M2-2.5a3.2 3.2 0 1 0 0 5" stroke="white" stroke-width="1.6"/>
                            </g>
                            @if ($i < 2)
                                <path d="M0 30V{{ $gap - 31 }}" class="route dash trace"/>
                            @endif
                        </g>
                        <text x="91" y="-4" class="left">{{ $theme }}</text>
                        <text x="91" y="16" class="left note {{ $i === 2 ? 'accent' : '' }}">{{ $change }}</text>
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
