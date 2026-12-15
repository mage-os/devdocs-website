<x-diagram :name="$name" label="Automatic Translation 2.4.4 saves each product and store view separately. When the German mug fails to save, its text, timestamp and skip flag roll back together. The other five translations succeed. The next run retries the German mug." toggle="Run again after the fix">
    <x-slot:initial>Five translations saved. The German mug is still eligible.</x-slot:initial>
    <x-slot:alternate>Only the German mug needed a retry. All three fields saved.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $width = $compact ? 350 : 660;
            $pad = $compact ? 14 : 26;
            $gap = $compact ? 12 : 20;
            $cell = $compact ? 104 : 196;
            $first = $width - $pad - 2 * $cell - $gap;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $width }} 411" aria-hidden="true">
            <text x="{{ $pad }}" y="28" class="caption left">AUTOMATIC TRANSLATION 2.4.4</text>
            <text x="{{ $width - $pad }}" y="28" class="caption accent right initial">RUN 1</text>
            <text x="{{ $width - $pad }}" y="28" class="caption accent right alternate">RUN 2</text>
            <text x="{{ $pad }}" y="63" class="left">Product</text>
            <text x="{{ $first + $cell / 2 }}" y="63">German</text>
            <text x="{{ $first + $cell * 1.5 + $gap }}" y="63">French</text>

            @foreach ([['Shirt', 'T-Shirt', 'T-shirt'], ['Mug', 'Tasse', 'Tasse'], ['Box', 'Karton', 'Boîte']] as $i => [$product, $de, $fr])
                <g transform="translate(0 {{ 100 + 55 * $i }})">
                    <use href="#dg-{{ strtolower($product) }}" transform="translate({{ $pad + ($compact ? 17 : 26) }} 0) scale({{ $compact ? .6 : .77 }})"/>
                    <text x="{{ $pad + ($compact ? 40 : 64) }}" y="5" class="left">{{ $product }}</text>
                    @foreach ([$de, $fr] as $j => $text)
                        @php($retry = $i === 1 && $j === 0)
                        <g transform="translate({{ $first + $j * ($cell + $gap) }} 0)">
                            <rect y="-22" width="{{ $cell }}" height="44" rx="9" class="{{ $retry ? 'hot' : 'panel' }}"/>
                            <g @class(['alternate' => $retry])>
                                <use href="#dg-check" x="{{ $cell / 2 - 30 }}" @class(['skipped' => ! $retry])/>
                                <text x="{{ $cell / 2 - 11 }}" y="5" class="left">{{ $text }}</text>
                            </g>
                            @if ($retry)
                                <g class="initial">
                                    <use href="#dg-stop" x="{{ $cell / 2 - 30 }}"/>
                                    <text x="{{ $cell / 2 - 11 }}" y="5" class="left accent">Failed</text>
                                </g>
                            @endif
                        </g>
                    @endforeach
                </g>
            @endforeach

            <path d="M{{ $first }} 155h-2q-8 0-8 8v74q0 8 8 8h{{ $cell / 2 - 6 }}q8 0 8 8v4" class="route dash trace"/>
            <rect x="{{ $pad }}" y="262" width="{{ $width - 2 * $pad }}" height="130" rx="11" class="panel"/>
            <g transform="translate({{ $pad + 16 }} 288)">
                <text class="left">Mug · German</text>
                <text x="{{ $width - 2 * $pad - 32 }}" class="right accent initial">Rolled back</text>
                <text x="{{ $width - 2 * $pad - 32 }}" class="right success alternate">Saved together</text>
                <path d="M0 13h{{ $width - 2 * $pad - 32 }}" class="line"/>
                @foreach (['Product name' => 'Tasse', 'last_translation_date' => '09:15', 'skip_translation' => '1'] as $field => $value)
                    <g transform="translate(0 {{ 37 + $loop->index * 24 }})">
                        <text class="left mono">{{ $field }}</text>
                        <text x="{{ $width - 2 * $pad - 32 }}" class="right note initial">Unchanged</text>
                        <text x="{{ $width - 2 * $pad - 32 }}" class="right mono success alternate">{{ $value }}</text>
                    </g>
                @endforeach
            </g>
        </svg>
    @endforeach
</x-diagram>
