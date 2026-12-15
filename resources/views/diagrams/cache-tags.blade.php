<x-diagram :name="$name" label="Saving FAQ 2 purges the list and FAQ 2 detail page. A page tagged only with vendor_faq_3 stays cached." toggle="Save FAQ 2">
    <x-slot:initial>All three pages are cached.</x-slot:initial>
    <x-slot:alternate>Only matching pages need a fresh response.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 419' : '0 0 660 326' }}" aria-hidden="true">
            @if ($compact)
                <use href="#dg-file" transform="translate(83 55) rotate(-8)"/>
                <text x="202" y="52">FAQ 2</text>
                <text x="202" y="72" class="note">Two matching tags</text>
                <path d="M56 56H37q-12 0-12 12v165q0 12 12 12h10M25 133q0 12 12 12h10" class="line initial"/>
                <path d="M56 56H37q-12 0-12 12v165q0 12 12 12h10M25 133q0 12 12 12h10" class="wire dash trace alternate"/>
            @else
                <use href="#dg-file" transform="translate(84 88) rotate(-8) scale(1.3)"/>
                <text x="84" y="146">FAQ 2</text>
                <path d="M129 91h27q11 0 11-11v-7q0-11 11-11h16M167 80v72q0 11 11 11h16" class="line initial"/>
                <path d="M129 91h27q11 0 11-11v-7q0-11 11-11h16M167 80v72q0 11 11 11h16" class="wire dash trace alternate"/>
                <text x="84" y="268" class="caption">UNRELATED</text>
            @endif
            @foreach (['Home page list', 'FAQ 2 detail', 'FAQ 3 alone'] as $i => $title)
                <g transform="translate({{ $compact ? '53 '.(145 + $i * 100) : '200 '.(62 + $i * 101) }})">
                    <rect y="-40" width="{{ $compact ? 282 : 436 }}" height="80" rx="12" class="panel"/>
                    @if ($i < 2)
                        <rect y="-40" width="{{ $compact ? 282 : 436 }}" height="80" rx="12" class="hot alternate"/>
                    @endif
                    <use href="#dg-browser" transform="translate({{ $compact ? 35 : 44 }} 0) scale({{ $compact ? .75 : .89 }})"/>
                    <text class="left" x="{{ $compact ? 71 : 93 }}" y="-4">{{ $title }}</text>
                    <text class="mono left muted" x="{{ $compact ? 71 : 93 }}" y="17">vendor_faq{{ $i ? '_'.($i + 1) : '' }}</text>
                    <g transform="translate({{ $compact ? 244 : 380 }} 0)">
                        <g @class(['initial' => $i < 2])>
                            <use href="#dg-check" y="-10"/>
                            <text y="19" class="caption success">HIT</text>
                        </g>
                        @if ($i < 2)
                            <g class="alternate">
                                <use href="#dg-stop" y="-10"/>
                                <text y="19" class="caption accent">MISS</text>
                            </g>
                        @endif
                    </g>
                </g>
            @endforeach
        </svg>
    @endforeach
</x-diagram>
