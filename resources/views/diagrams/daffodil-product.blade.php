<x-diagram :name="$name" label="Angular calls get with SKU TEST-001. Daffodil sends the store view to Mage-OS over GraphQL, then maps the returned SKU to the product ID. Angular displays the name from that store view." toggle="German store view">
    <x-slot:initial>With Store: en, Mage-OS returns “Mug”.</x-slot:initial>
    <x-slot:alternate>With Store: de, Mage-OS returns “Tasse”.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            // Follow the request to the catalog, then the response back to the component.
            $paths = $compact
                ? ['M147 117v55', 'M147 282v55', 'M203 337v-55', 'M203 172v-55']
                : ['M146 75H275', 'M385 75H524', 'M524 116H385', 'M275 116H146'];
            $browser = $compact ? 'translate(94 62) scale(.86)' : 'translate(80 95)';
            $query = $compact ? '75 305' : '455 41';
            $response = $compact ? '275 305' : '455 140';
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $compact ? '350 454' : '660 226' }}" aria-hidden="true">
            @if ($compact)
                @foreach ([15, 180, 345] as $y)
                    <rect class="panel" x="30" y="{{ $y }}" width="290" height="94" rx="14"/>
                @endforeach
            @endif
            @foreach ($paths as $step => $path)
                <path d="{{ $path }}" class="{{ $step < 2 ? 'route' : 'link' }}"/>
            @endforeach

            <g transform="{{ $browser }}">
                <rect class="panel" x="-56" y="-46" width="112" height="92" rx="9"/>
                <path d="M-55-29H55" stroke="var(--line)"/>
                <circle cx="-45" cy="-37" r="2.5" fill="var(--orange)"/>
                <circle cx="-36" cy="-37" r="2.5" fill="var(--dg-edge)"/>
                <circle cx="-27" cy="-37" r="2.5" fill="var(--dg-edge)"/>
            </g>
            <g transform="translate({{ $compact ? '94 227' : '330 95' }})">
                @include('partials.illustrations.daffodil', ['placement' => $compact ? 'scale(.84)' : 'scale(1)'])
            </g>
            <use href="#dg-server" transform="translate({{ $compact ? '94 392' : '584 95' }}) scale({{ $compact ? 1.15 : 1.45 }})"/>

            <g transform="translate({{ $compact ? '230 58' : '80 186' }})">
                <text>Angular</text>
                <text class="note" y="19">Product component</text>
            </g>
            <g transform="translate({{ $compact ? '230 223' : '330 186' }})">
                <text>Daffodil</text>
                <text class="note" y="19">Magento driver</text>
            </g>
            <g transform="translate({{ $compact ? '230 388' : '584 186' }})">
                <text>Mage-OS</text>
                <text class="note" y="19">Product catalog</text>
            </g>

            <text class="mono accent" x="{{ $compact ? 75 : 210 }}" y="{{ $compact ? 149 : 60 }}">get('TEST-001')</text>
            <text transform="translate({{ $query }})" class="mono accent">/graphql</text>
            <text transform="translate({{ $response }})" class="mono">sku: TEST-001</text>
            <g transform="translate({{ $compact ? '275 140' : '210 140' }})">
                <text class="mono success">DaffProduct</text>
                <text class="mono" y="19">id: TEST-001</text>
            </g>

            @foreach (['en' => 'Mug', 'de' => 'Tasse'] as $store => $product)
                <g class="{{ $loop->first ? 'initial' : 'alternate' }}">
                    <text transform="translate({{ $query }})" y="19" class="mono">Store: {{ $store }}</text>
                    <text transform="translate({{ $response }})" y="19" class="mono success">name: "{{ $product }}"</text>
                    @foreach ($paths as $step => $path)
                        <path class="packet" d="{{ $path }}" pathLength="1" stroke="{{ $step < 2 ? 'var(--orange)' : 'var(--dg-success)' }}"
                              style="animation-delay: {{ $step * .65 }}s"/>
                    @endforeach
                    <g transform="{{ $browser }}">
                        <g class="product">
                            <use href="#dg-mug" transform="translate(0 -1) scale(.83)"/>
                            <text y="35">{{ $product }}</text>
                        </g>
                    </g>
                </g>
            @endforeach
        </svg>
    @endforeach
</x-diagram>
