<div class="docs-navigation" x-trap.inert.noscroll="navIsOpen"
     @resize.window="if (window.innerWidth >= 1024) navIsOpen = false"
     @keydown.escape.window="navIsOpen = false"
     @keydown.ctrl.k.window="navIsOpen = false"
     @keydown.meta.k.window="navIsOpen = false"
     @keydown.slash.window="navIsOpen = false"
     @click.outside="navIsOpen = false">
    <header class="docs-toolbar">
        <div class="toolbar-inner">
            <a class="brand" href="/">
                <img width="46" height="23" src="/img/Mage-OSLogoMark.svg" alt="">
                Mage-OS <span>DevDocs</span>
            </a>

            <div class="toolbar-search">
                <div id="docsearch" @click="navIsOpen = false">
                    @unless (config('algolia.connections.main.id') && config('algolia.connections.main.search_key'))
                        @include('partials.guide-search')
                    @endunless
                </div>
                <span class="search-shortcut" aria-hidden="true">
                    <kbd x-text="/Mac|iPhone|iPad/.test(navigator.platform) ? '⌘' : 'Ctrl'">Ctrl</kbd><kbd>K</kbd>
                </span>
            </div>

            <div class="toolbar-actions">
                <a class="site-link" href="https://mage-os.org/">Mage-OS.org <x-icon name="external"/></a>
                <a class="github-link icon-button" href="https://github.com/mage-os/devdocs" aria-label="DevDocs on GitHub">
                    <img width="20" height="20" src="/img/social/github.min.svg" alt="">
                </a>
                <div class="theme-switch" x-data="{ open: false, preference: localStorage.theme }"
                     @click.outside="open = false" @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                     @keydown.escape="open = false; $refs.theme.focus()">
                    <button class="icon-button" x-ref="theme" title="Change theme" aria-label="Change theme"
                            @click="open = !open; navIsOpen = false" :aria-expanded="open" aria-controls="themes">
                        <x-icon name="light"/>
                        <x-icon name="dark"/>
                    </button>
                    <div id="themes" x-show="open" x-cloak>
                        @foreach (['light', 'dark', 'system'] as $mode)
                            <button @click="localStorage.theme = preference = '{{ $mode }}'; updateTheme(); open = false; $refs.theme.focus()"
                                    :aria-pressed="preference === '{{ $mode }}'">
                                <x-icon :name="$mode"/> {{ ucfirst($mode) }} <x-icon name="check"/>
                            </button>
                        @endforeach
                    </div>
                </div>
                <button class="menu-toggle icon-button" aria-label="Menu" aria-controls="docs-menu"
                        :aria-expanded="navIsOpen" @click="navIsOpen = !navIsOpen">
                    <x-icon name="menu"/>
                    <x-icon name="close"/>
                </button>
            </div>
        </div>
    </header>

    <nav id="docs-menu" aria-label="Documentation" :class="{ 'is-open': navIsOpen }">
        @foreach ($index as $group => $links)
            <details @if($section === $group) open @endif>
                <summary>
                    <x-icon :name="$group"/> {{ $group }} <x-icon name="chevron"/>
                </summary>
                <ul>
                    @foreach ($links as $url => $label)
                        <li>
                            <a href="{{ $url }}" @if ($url === $currentPath) aria-current="page" @endif>
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>
        @endforeach
    </nav>
</div>
