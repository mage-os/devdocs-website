<x-diagram :name="$name" label="After a shopper adds another item and goes back, the subtotal reflects both items. A browser cache restore keeps Delivery information open. A fresh load starts with it closed." toggle="Load the page afresh">
    <x-slot:initial>The browser restores Alpine state. Hyvä refreshes the cart.</x-slot:initial>
    <x-slot:alternate>Alpine runs init() again. The notice starts closed.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php($gap = $compact ? 64 : 91)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 496' : '0 0 660 310' }}" aria-hidden="true">
            <g transform="translate({{ $compact ? '48 40' : '54 55' }})">
                <path d="M0 22V{{ $gap - 22 }}M0 {{ $gap + 22 }}V{{ $gap * 2 - 22 }}" class="route dash trace"/>
                <use href="#dg-browser" transform="scale(.78)"/>
                <text x="40" y="-3" class="left">Open Delivery information</text>
                <text x="40" y="18" class="left note">Cart subtotal €24.00</text>
                <g transform="translate(0 {{ $gap }})">
                    <use href="#dg-box" transform="scale(.68)"/>
                    <circle cx="15" cy="-10" r="9" fill="var(--dg-success)"/>
                    <path d="M11-10h8m-4-4v8" stroke="var(--surface)" stroke-width="2"/>
                    <text x="40" y="-3" class="left">Add a second product</text>
                    <text x="40" y="18" class="left note">Another €18.00 in the same tab</text>
                </g>
                <g transform="translate(0 {{ $gap * 2 }})">
                    <circle r="19" class="hot"/>
                    <path d="M-9 0H9M-2-7l-7 7 7 7" stroke="var(--orange)" stroke-width="3"/>
                    <text x="40" y="-3" class="left">Back to the first product</text>
                    <text x="40" y="18" class="left mono muted">pageshow</text>
                    <text x="40" y="38" class="left mono accent initial">event.persisted = true</text>
                    <text x="40" y="38" class="left mono muted alternate">event.persisted = false</text>
                </g>
            </g>
            <g transform="translate({{ $compact ? '21 224' : '325 30' }})">
                <rect y="4" width="308" height="248" rx="11" fill="var(--dg-shadow)"/>
                <rect width="308" height="248" rx="11" class="panel"/>
                <circle cx="16" cy="15" r="3" fill="var(--orange)"/>
                <circle cx="27" cy="15" r="3" fill="var(--dg-edge)"/>
                <circle cx="38" cy="15" r="3" fill="var(--dg-edge)"/>
                <text x="154" y="19" class="caption initial">RESTORED PAGE</text>
                <text x="154" y="19" class="caption alternate">FRESH LOAD</text>
                <use href="#dg-hyva" transform="translate(287 15) scale(.34)"/>
                <path d="M0 30h308" class="line"/>
                <rect x="14" y="42" width="280" height="32" rx="6" fill="var(--dg-side)"/>
                <text x="26" y="63" class="left note">Cart subtotal</text>
                <text x="254" y="63" class="right success">€42.00</text>
                <use href="#dg-check" x="274" y="58"/>
                <g transform="translate(56 123)">
                    <ellipse cy="23" rx="33" ry="5" fill="var(--dg-shadow)"/>
                    <path d="M21-12C48-18 44 14 20 12" stroke="#dc510d" stroke-width="7"/>
                    <path d="M-24-18h48v30q0 12-24 12t-24-12Z" fill="url(#dg-orange)"/>
                    <ellipse cy="-18" rx="24" ry="6" fill="#ffe1b7"/>
                    <ellipse cy="-18" rx="19" ry="3.6" fill="#a93809"/>
                    <path d="M-16 12-6-2 0 6 6-4 17 12Z" fill="#fff5df"/>
                    <circle cx="-13" cy="-5" r="2" fill="#fff5df"/>
                </g>
                <text x="113" y="114" class="left">Trail mug</text>
                <text x="113" y="136" class="left note">€24.00</text>
                <path d="M14 163h280" class="line"/>
                <text x="23" y="187" class="left">Delivery information</text>
                <path d="M268 181l6 6 6-6" class="line alternate"/>
                <g class="initial">
                    <path d="M268 187l6-6 6 6" class="wire"/>
                    <text x="23" y="209" class="left note">Orders placed on weekdays before</text>
                    <text x="23" y="227" class="left note">2 pm ship the same day.</text>
                </g>
            </g>
        </svg>
    @endforeach
</x-diagram>
