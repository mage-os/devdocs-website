<x-diagram :name="$name" label="Checkout sends a public hash to Mage-OS. The vault looks up the token using that hash and the quote customer. Only Mage-OS sends the gateway token to the payment provider. After the payment is saved, the observer links the token to the order payment.">
    @foreach ([false, true] as $compact)
        @php
            $x = $compact ? 175 : 330;
            $gap = $compact ? 131 : 227;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $x * 2 }} 412" aria-hidden="true">
            <g transform="translate({{ $x }} 0)">
                <g transform="translate(-{{ $gap }} 48)">
                    <use href="#dg-browser" x="-4" y="-3"/>
                    <g transform="translate(11 10) rotate(-8)">
                        <rect x="-18" y="-12" width="36" height="24" rx="4" fill="url(#dg-orange)"/>
                        <path d="M-18-5h36" stroke="#ab3906" stroke-width="4"/>
                        <path d="M-12 5h10M4 5h6" stroke="#fff1d9" stroke-width="2.5"/>
                    </g>
                    <text y="44">Browser</text>
                    <path d="M0 56v42" class="line dash"/>
                </g>
                <g transform="translate(0 48)">
                    <rect x="-27" y="-22" width="54" height="48" rx="6" fill="var(--dg-shadow)" stroke="var(--dg-edge)"/>
                    <rect x="-27" y="-26" width="54" height="48" rx="6" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
                    <rect x="-20" y="-19" width="40" height="34" rx="3" fill="var(--dg-side)" stroke="var(--dg-edge)"/>
                    <path d="M-20-13v5M-20 4v5" stroke="var(--dg-edge)" stroke-width="5"/>
                    <circle cy="-2" r="11" fill="url(#dg-orange)"/>
                    <path d="M0-10v8l-7 4M0-2l7 4" stroke="#fff1d9" stroke-width="2.5"/>
                    <circle cy="-2" r="3" fill="#fff1d9"/>
                    <text y="44">Mage-OS</text>
                    <path d="M0 56v70M0 180v114" class="line dash"/>
                </g>
                <g transform="translate({{ $gap }} 48)">
                    <path d="M-24-9h48v29h-48Z" fill="var(--dg-shadow)"/>
                    @foreach ([-21,-7,7,21] as $column)
                        <rect x="{{ $column - 4 }}" y="-9" width="8" height="29" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
                    @endforeach
                    <path d="M-30-10 0-27 30-10v4h-60Z" fill="url(#dg-orange)"/>
                    <circle cy="-15" r="3" fill="#fff1d9"/>
                    <path d="M-30 24v-4h5v-4h50v4h5v4Z" fill="var(--dg-side)" stroke="var(--dg-edge)"/>
                    <text y="44">Provider</text>
                    <path d="M0 56V274" class="line dash"/>
                </g>
                <path d="M-{{ $gap }} 146H-4" class="route dash trace"/>
                <circle cx="-{{ $gap }}" cy="146" r="3" fill="var(--orange)"/>
                <g transform="translate(-{{ $gap / 2 }} 146)">
                    <text y="-22" class="note">Public hash</text>
                    <circle r="14" class="hot"/>
                    <text y="5" class="accent">#</text>
                </g>
                <rect x="-110" y="173" width="220" height="55" rx="10" class="panel"/>
                <text y="195">Vault lookup</text>
                <text y="215" class="note">Public hash + quote customer</text>
                <path d="M0 270H{{ $gap - 4 }}" class="route dash trace"/>
                <circle cy="270" r="3" fill="var(--orange)"/>
                <g transform="translate({{ $gap / 2 }} 270)">
                    <text y="-22" class="note">Gateway token</text>
                    <path d="M0-16 14-8V8L0 16-14 8V-8Z" fill="url(#dg-orange)"/>
                    <circle cy="-3" r="4" fill="#fff1d9"/>
                    <path d="M0-2v8" stroke="#fff1d9" stroke-width="3"/>
                    <text y="42" class="note">Payment result</text>
                </g>
                <path d="M{{ $gap }} 322H4" class="link"/>
                <circle cx="{{ $gap }}" cy="322" r="3" fill="var(--icon)"/>
                <rect x="-145" y="342" width="290" height="49" rx="11" class="panel"/>
                <g transform="translate(-116 366) rotate(-36)" stroke="var(--dg-success)" stroke-width="2.5">
                    <rect x="-16" y="-6" width="13" height="12" rx="5"/>
                    <rect x="3" y="-6" width="13" height="12" rx="5"/>
                    <path d="M-8 0H8"/>
                </g>
                <text x="17" y="372" class="success">Token linked to order payment</text>
            </g>
        </svg>
    @endforeach
</x-diagram>
