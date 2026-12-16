<g transform="{{ $placement ?? 'translate(180 75) scale(1.38)' }}">
    <path d="M-1 41Q6 16-6-8" stroke="#218664" stroke-width="5"/>
    <path d="M0 42Q-28 44-37 12Q-10 15 0 42Z" fill="#58ba90"/>
    <path d="M0 42Q-28 44-37 12Z" fill="#228561"/>
    <path d="M0 42Q3 13 40 7Q34 39 0 42Z" fill="#72cf97"/>
    <path d="M0 42 40 7Q34 39 0 42Z" fill="#239771"/>
    <g transform="translate(-3 -12) rotate(-12)">
        @foreach ([0, 120, 240, 60, 180, 300] as $angle)
            <g transform="rotate({{ $angle }})">
                <path d="M0 3Q-27-13 0-39Q27-13 0 3Z" fill="{{ $loop->index < 3 ? '#ffb326' : '#ffe172' }}"/>
                <path d="M0 3Q27-13 0-39Q6-19 0 3Z" fill="{{ $loop->index < 3 ? '#f88a15' : '#ffc32f' }}"/>
            </g>
        @endforeach
        <circle r="14" fill="#ef650b"/>
        <circle cy="-3" r="13" fill="#ff9122" stroke="#ffb430" stroke-width="2"/>
        <circle cy="-3" r="8" fill="#e05a0b"/>
        <path d="M-4-3h.1M3-6h.1M2 0h.1" stroke="#ffed99" stroke-width="3.5"/>
    </g>
</g>
