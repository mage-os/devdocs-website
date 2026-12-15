<x-diagram :name="$name" label="At 10:00 the previous run holds the lock, so the job stays pending. With a 15-minute start window and the lock free, a retry at 10:08 starts the job. A first retry at 10:16 marks the same job missed." toggle="Wait until 10:16">
    <x-slot:initial>At 10:08 the job can still start.</x-slot:initial>
    <x-slot:alternate>At 10:16 cron skips the job.</x-slot:alternate>
    @foreach ([false, true] as $compact)
        @php
            $w = $compact ? 350 : 660;
            $bar = $compact ? 280 : 400;
            $row = $compact ? 264 : 196;
        @endphp
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="0 0 {{ $w }} {{ $row + 105 }}" aria-hidden="true">
            <g transform="translate({{ $compact ? '78 76' : '109 103' }}) scale({{ $compact ? .88 : 1.16 }})">
                <path d="M-44-44l-9-9m97 9 9-9" stroke="var(--dg-edge)" stroke-width="8"/>
                <path d="M-60-42q-10-25 18-21l7 3-23 23ZM60-42q10-25-18-21l-7 3 23 23Z" fill="url(#dg-orange)"/>
                <circle cy="3" r="58" fill="var(--dg-shadow)" stroke="var(--dg-edge)"/>
                <circle r="58" fill="url(#dg-face)" stroke="var(--dg-edge)"/>
                <path d="M0 0V-52A52 52 0 0 1 52 0Z" fill="var(--tint)"/>
                <path d="M0-51A51 51 0 0 1 51 0" class="wire dash trace"/>
                @for ($i = 0; $i < 12; $i++)
                    <path d="M0-47v5" stroke="var(--icon)" stroke-width="2.4" transform="rotate({{ $i * 30 }})"/>
                @endfor
                <path d="M0 0l-24-17" stroke="var(--ink)" stroke-width="5"/>
                <path d="M0 7V-37" class="minute-hand" stroke="var(--orange)" stroke-width="3.5"/>
                <circle r="5" fill="var(--orange)"/>
                <circle r="2" fill="var(--surface)"/>
                <text y="26" class="mono initial">10:08</text>
                <text y="26" class="mono alternate">10:16</text>
            </g>
            <g transform="translate({{ $compact ? '154 46' : '211 43' }})">
                <text class="caption left">DUE AT 10:00</text>
                <text y="25" class="left">Previous run holds{{ $compact ? '' : ' the lock' }}</text>
                @if ($compact)
                    <text y="45" class="left">the lock</text>
                @endif
                <text y="{{ $compact ? 69 : 47 }}" class="left mono accent">status = pending</text>
            </g>
            <g transform="translate({{ $compact ? '35 199' : '211 144' }})">
                <text x="{{ $bar * .375 }}" y="-24" class="note">15-minute start window</text>
                <path d="M0 0H{{ $bar }}" stroke="var(--dg-shadow)" stroke-width="10"/>
                <path d="M0 0H{{ $bar * .75 }}" stroke="var(--orange)" stroke-width="10"/>
                <path d="M0-9V9M{{ $bar * .75 }}-9V9" stroke="var(--icon)" stroke-width="2"/>
                <text y="31" class="mono">10:00</text>
                <text x="{{ $bar * .75 }}" y="31" class="mono">10:15</text>
                <use href="#dg-check" x="{{ $bar * .4 }}" class="initial"/>
                <use href="#dg-stop" x="{{ $bar * .8 }}" class="alternate"/>
            </g>
            <g transform="translate(0 {{ $row }})">
                <rect x="17" width="{{ $w - 34 }}" height="83" rx="11" class="panel"/>
                <use href="#dg-db" transform="translate({{ $compact ? 49 : 62 }} 42) scale(.74)"/>
                <g transform="translate({{ $compact ? 83 : 110 }} 0)">
                    <text y="33" class="left mono muted">cron_schedule</text>
                    <text y="58" class="left">Lock free at <tspan class="initial">10:08</tspan><tspan class="alternate">10:16</tspan></text>
                </g>
                <g transform="translate({{ $w - ($compact ? 74 : 102) }} 42)">
                    <rect x="-47" y="-17" width="94" height="34" rx="17" fill="var(--dg-success)" fill-opacity=".12" class="initial"/>
                    <rect x="-47" y="-17" width="94" height="34" rx="17" class="alternate hot"/>
                    <text y="5" class="mono success initial">running</text>
                    <text y="5" class="mono accent alternate">missed</text>
                </g>
            </g>
        </svg>
    @endforeach
</x-diagram>
