<x-diagram :name="$name" label="Update on Save updates the index before returning. Update by Schedule returns once a trigger has recorded the IDs. The index can stay stale until cron catches up." toggle="Pause cron">
    <x-slot:initial>Cron processes the waiting IDs.</x-slot:initial>
    <x-slot:alternate>New IDs accumulate in the changelog.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $w = $compact ? 350 : 660;
            $start = $compact ? 50 : 72;
            $end = $w - $start;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $w }} {{ $compact ? 373 : 345 }}" aria-hidden="true">
            <text x="22" y="30" class="left caption">UPDATE ON SAVE</text>
            <text x="{{ $w - 22 }}" y="30" class="right mono muted">realtime</text>
            <path d="M{{ $start + 28 }} 80H{{ $w/2 - 31 }}" class="route"/>
            <path d="M{{ $w/2 + 31 }} 80H{{ $end - 28 }}" class="route"/>
            <use href="#dg-file" transform="translate({{ $start }} 80) scale(.8)"/>
            <use href="#dg-db" transform="translate({{ $w/2 }} 80) scale(.88)"/>
            <use href="#dg-check" transform="translate({{ $end }} 80) scale(1.6)"/>
            <text x="{{ $start }}" y="126">Save</text>
            <text x="{{ $w/2 }}" y="126">Update index</text>
            <text x="{{ $end }}" y="126">Return</text>
            <path d="M20 151H{{ $w - 20 }}" class="line dash"/>
            <text x="22" y="181" class="left caption">UPDATE BY SCHEDULE</text>
            <text x="{{ $w - 22 }}" y="181" class="right mono muted">schedule</text>
            <g transform="translate({{ $compact ? 43 : 72 }} 231)">
                <use href="#dg-file" transform="scale(.8)"/>
                <text y="45">Save</text>
            </g>
            @php($gap = $compact ? 88 : 172)
            @php($x = $compact ? 43 : 72)
            @foreach (['Log IDs', 'Cron', 'Index'] as $i => $step)
                <g transform="translate({{ $x + ($i + 1) * $gap }} 231)" @class(['skipped' => $i > 0])>
                    <path d="M-{{ $gap - 27 }} 0H-28" class="route {{ $i ? 'trace dash' : '' }}"/>
                    <use href="#dg-{{ ['server','clock','db'][$i] }}" transform="scale(.78)"/>
                    <text y="45">{{ $step }}</text>
                </g>
            @endforeach
            <use class="alternate" href="#dg-stop" x="{{ $x + $gap * 2 + 14 }}" y="218"/>
            <path d="M{{ $x + $gap }} 287v10H{{ $x + 3 * $gap }}v-10" class="wire"/>
            <text x="{{ $w/2 }}" y="323" class="note accent initial">The index can lag after the save returns.</text>
            <text x="{{ $w/2 }}" y="323" class="note accent alternate">Cron is paused. The index stays stale.</text>
            @if ($compact)
                <text x="175" y="348" class="note">The trigger records the IDs before the return.</text>
            @endif
        </svg>
    @endforeach
</x-diagram>
