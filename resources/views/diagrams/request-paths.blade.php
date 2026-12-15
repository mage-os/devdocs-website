<x-diagram :name="$name" label="A Varnish hit returns before PHP. A built-in cache hit reaches PHP but skips routing. A miss runs the matched controller and renders its result.">
    @foreach ([false, true] as $compact)
        <svg class="{{ $compact ? 'compact' : 'wide' }}" viewBox="{{ $compact ? '0 0 350 464' : '0 0 660 342' }}" aria-hidden="true">
            @foreach (['Varnish hit', 'Built-in cache hit', 'Cache miss'] as $i => $label)
                <g transform="translate(0 {{ $compact ? 25 + $i * 150 : 63 + $i * 108 }})">
                    @if ($i)
                        <path d="M20 {{ $compact ? -21 : -54 }}H{{ $compact ? 330 : 640 }}" class="line dash"/>
                    @endif
                    <text x="{{ $compact ? 175 : 22 }}" y="{{ $compact ? 9 : -4 }}" @class(['left' => ! $compact])>{{ $label }}</text>
                    <text x="{{ $compact ? 175 : 22 }}" y="{{ $compact ? 28 : 17 }}" class="note {{ $compact ? '' : 'left' }}">{{ ['PHP never runs', 'Routing is skipped', 'Controller runs'][$i] }}</text>
                    @php
                        $stages = [
                            [['browser','Request'],['server','Varnish'],['file','Response']],
                            [['browser','Request'],['code','PHP'],['db','Cache'],['file','Response']],
                            [['browser','Request'],['code','PHP'],['server','Router'],['file','Action'],['browser','Result']],
                        ][$i];
                        $step = ($compact ? 270 : 420) / (count($stages) - 1);
                    @endphp
                    @foreach ($stages as $j => [$icon,$title])
                        <g transform="translate({{ ($compact ? 40 : 194) + $step * $j }} {{ $compact ? 72 : -7 }})">
                            @if ($j)
                                <path d="M-{{ $step - 25 }} 0H-25" class="route {{ $i < 2 ? 'dash trace' : '' }}"/>
                            @endif
                            <use href="#dg-{{ $icon }}" transform="scale({{ $compact ? .66 : .77 }})"/>
                            <text y="39" class="note">{{ $title }}</text>
                        </g>
                    @endforeach
                </g>
            @endforeach
        </svg>
    @endforeach
</x-diagram>
