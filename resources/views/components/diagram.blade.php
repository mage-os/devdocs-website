@props(['name', 'label', 'toggle' => null])

<figure id="diagram-{{ $name }}" class="guide-diagram" data-diagram="{{ $name }}">
    <div role="img" aria-label="{{ $label }}">
        {{ $slot }}
    </div>
    @if (isset($controls))
        <figcaption>{{ $controls }}</figcaption>
    @elseif ($toggle)
        <figcaption>
            <label>
                <input type="checkbox" role="switch">
                {{ $toggle }}
            </label>
            <span aria-live="polite">
                <span class="initial">{{ $initial }}</span>
                <span class="alternate">{{ $alternate }}</span>
            </span>
        </figcaption>
    @endif
</figure>
