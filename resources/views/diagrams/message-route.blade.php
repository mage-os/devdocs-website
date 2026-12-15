<x-diagram :name="$name" label="A publisher sends vendor_notify.notification to the magento exchange. The binding sends it to the queue. A consumer calls NotifierInterface::send.">
    @foreach ([false, true] as $compact)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 476' : '0 0 660 314' }}" aria-hidden="true">
            <g transform="translate({{ $compact ? '175 45' : '330 44' }})">
                <rect x="-136" y="-24" width="272" height="48" rx="10" class="hot"/>
                <text y="-5" class="caption accent">TOPIC</text>
                <text y="13" class="mono">vendor_notify.notification</text>
                <text y="44" class="mono muted">communication.xml</text>
            </g>
            @if ($compact)
                <path d="M56 161v33M56 243v33M56 330v33" class="route dash trace"/>
            @else
                <path d="M131 157h85M288 157h82M450 157h78" class="route dash trace"/>
            @endif
            @foreach (['Publisher', 'Exchange', 'Queue', 'Consumer'] as $i => $title)
                <g transform="translate({{ $compact ? '56 '.(134 + 84 * $i) : (95 + 157 * $i).' 157' }})">
                    @switch($i)
                        @case(0)
                            <use href="#dg-browser"/>
                            <use href="#dg-envelope" transform="translate(15 12) scale(.71)"/>
                            @break
                        @case(1)
                            <use href="#dg-slab" y="6"/>
                            <path d="M-19-9 0-19 19-9 0 1Z" fill="url(#dg-orange)"/>
                            <path d="M-9-9H8l-4-3M8-9l-4 3" stroke="white" stroke-width="2"/>
                            @break
                        @case(2)
                            @foreach ([-1, 0, 1] as $offset)
                                <g transform="translate({{ 11 * $offset }} {{ 9 * $offset }}) scale(.83)" stroke="var(--surface)">
                                    <use href="#dg-envelope"/>
                                </g>
                            @endforeach
                            @break
                        @case(3)
                            <use href="#dg-server"/>
                            <use href="#dg-check" x="19" y="17"/>
                            @break
                    @endswitch
                    <g transform="{{ $compact ? 'translate(158 -13)' : 'translate(0 60)' }}">
                        <text>{{ $title }}</text>
                        <text y="22" class="note">{{ ['Publish to topic', 'magento', 'Receive a copy', 'Call handler'][$i] }}</text>
                        <text y="47" class="mono accent">{{ ['queue_publisher.xml', 'queue_topology.xml', 'queue_topology.xml', 'queue_consumer.xml'][$i] }}</text>
                    </g>
                </g>
            @endforeach
            <text x="{{ $compact ? 175 : 330 }}" y="{{ $compact ? 454 : 296 }}" class="mono">NotifierInterface::send()</text>
        </svg>
    @endforeach
</x-diagram>
