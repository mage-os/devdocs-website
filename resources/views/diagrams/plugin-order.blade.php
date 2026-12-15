<x-diagram :name="$name" label="A runs before and after B. Only when B calls $proceed() do C and the original method run inside B." toggle="Skip $proceed()">
    <x-slot:initial>B wraps C and the original method.</x-slot:initial>
    <x-slot:alternate>B returns its own result to A.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $w = $compact ? 350 : 660;
            $x = $w / 2;
            $inset = $compact ? 12 : 26;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $w }} 348" aria-hidden="true">
            <rect class="panel" x="{{ $inset }}" y="16" width="{{ $w - 2 * $inset }}" height="316" rx="14"/>
            <rect class="hot" x="{{ $inset * 2 }}" y="58" width="{{ $w - 4 * $inset }}" height="232" rx="11"/>
            <rect class="panel skipped" x="{{ $inset * 3 }}" y="102" width="{{ $w - 6 * $inset }}" height="144" rx="9"/>
            @foreach ([['A', 10, 38], ['B', 20, 80], ['C', 30, 124]] as $i => [$plugin, $order, $y])
                <g transform="translate({{ $inset * ($i + 1) + 22 }} {{ $y }})" @class(['skipped' => $i === 2])>
                    <circle r="13" fill="{{ $i === 1 ? 'var(--accent)' : 'var(--dg-side)' }}"/>
                    <text y="5" style="fill:{{ $i === 1 ? 'var(--surface)' : 'var(--ink)' }}">{{ $plugin }}</text>
                </g>
                <text x="{{ $w - $inset * ($i + 1) - 14 }}" y="{{ $y + 4 }}" class="right note {{ $i === 2 ? 'skipped' : '' }}">{{ $compact ? '' : 'sortOrder ' }}{{ $order }}</text>
            @endforeach
            <g transform="translate({{ $x }} 0)">
                <text y="43">A before</text>
                <path d="M0 49v15" class="link"/>
                <text y="85" class="accent initial">B calls $proceed()</text>
                <text y="85" class="accent alternate">B skips $proceed()</text>
                <g class="skipped">
                    <path d="M0 92v14M0 137v13M0 198v12M0 235v14" class="wire dash trace initial"/>
                    <text y="129">C before</text>
                    <rect x="-96" y="154" width="192" height="40" rx="9" fill="var(--ink)"/>
                    <use href="#dg-code" transform="translate(-69 174) scale(.53)"/>
                    <text x="15" y="179" style="fill:var(--surface)">Original method</text>
                    <text y="229">C after</text>
                </g>
                <text y="274" class="accent">B returns</text>
                <path d="M0 282v15" class="link"/>
                <text y="315">A after</text>
            </g>
            <path d="M{{ $x - 81 }} 80h-{{ $compact ? 7 : 65 }}q-12 0-12 12v165q0 12 12 12h{{ $compact ? 38 : 96 }}" class="route dash trace alternate"/>
        </svg>
    @endforeach
</x-diagram>
