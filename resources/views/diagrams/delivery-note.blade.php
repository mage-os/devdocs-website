<x-diagram :name="$name" label="The shipping form sends the delivery note in the REST payload. The SaveDeliveryNote plugin stores it on quote_address. With fieldset.xml alone the order field stays empty. The submit observer copies the note into sales_order_address.">
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 175 : 330;
            $gap = $compact ? 83 : 153;
            $record = $compact ? 77 : 141;
            $quote = $compact ? 247 : 167;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $x * 2 }} {{ $quote + 208 }}" aria-hidden="true">
            <g transform="translate(20 20)">
                <rect width="310" height="80" rx="11" class="panel"/>
                <text x="16" y="26" class="left">Delivery instructions</text>
                <rect x="14" y="37" width="237" height="29" rx="5" fill="var(--subtle)" stroke="var(--dg-edge)"/>
                <text x="23" y="56" class="left note">Leave the parcel at the back door</text>
                <use href="#dg-box" transform="translate(278 40) scale(.8)"/>
            </g>
            <g transform="translate({{ $compact ? '92 143' : '409 49' }})">
                <path d="{{ $compact ? 'M0-42v14' : 'M-78 0h46' }}" class="route"/>
                <rect x="-24" y="-19" width="48" height="38" rx="6" class="hot"/>
                <path d="M-6-10q-5 0-5 4v3l-4 3 4 3v3q0 4 5 4M6-10q5 0 5 4v3l4 3-4 3v3q0 4-5 4" class="wire"/>
                <text y="43">REST payload</text>
                <path d="M32 0H{{ $compact ? 124 : 129 }}" class="route dash trace"/>
            </g>
            <g transform="translate({{ $compact ? '251 143' : '570 49' }})">
                <path d="M-19-17h13a7 7 0 1 1 12 0h13v12a7 7 0 1 0 0 12v12H6a7 7 0 1 0-12 0h-13V6a7 7 0 1 1 0-12Z" fill="url(#dg-orange)"/>
                <text y="43">SaveDeliveryNote</text>
                <text y="62" class="note">Plugin</text>
            </g>
            <g transform="translate({{ $x }} {{ $quote }})">
                <path d="{{ $compact ? 'M107-104h36q12 0 12 12v80q0 12-12 12H97' : 'M240-44v32q0 12-12 12H97' }}" class="route dash trace"/>
                <rect x="-92" y="-25" width="184" height="50" rx="11" class="panel"/>
                <use href="#dg-db" transform="translate(-60 0) scale(.63)"/>
                <text x="19" y="5" class="mono">quote_address</text>
                <path d="M0 25v15" class="line"/>
                <path d="M0 40h-{{ $gap - 9 }}q-9 0-9 9v9" class="link"/>
                <path d="M0 40h{{ $gap - 9 }}q9 0 9 9v9" class="route"/>
                <circle cy="40" r="3" fill="var(--orange)"/>
                @foreach (['fieldset.xml only', 'Submit observer'] as $i => $label)
                    <g transform="translate({{ $i ? $gap : -$gap }} 64)">
                        <rect x="-{{ $record }}" width="{{ 2 * $record }}" height="124" rx="11" class="panel"/>
                        <text y="24">{{ $label }}</text>
                        <text y="45" class="mono muted">sales_order_address</text>
                        <use href="#dg-{{ $i ? 'check' : 'stop' }}" y="68"/>
                        @if ($i)
                            <text y="98" class="note success">Leave the parcel</text>
                            <text y="114" class="note success">at the back door</text>
                        @else
                            <text y="106" class="mono muted">NULL</text>
                        @endif
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
