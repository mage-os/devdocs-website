@extends('partials.layout')

@section('content')
    @php
        $section = collect($index)->search(fn ($links) => isset($links[$currentPath]));
    @endphp

    <x-accessibility.skip-to-content-link/>
    <div id="docsScreen">
        @include('partials.docs-header')

        <main id="main-content" class="guide">
            <header @class(['guide-header', 'long-title' => preg_match('/\S{16}/u', $title)])>
                <div class="guide-intro">
                    <div class="guide-path">
                        <a href="/"><x-icon name="Introduction"/> Docs</a>
                        @if ($section)
                            <x-icon name="chevron"/>
                            <span>{{ $section }}</span>
                        @endif
                    </div>
                    @if (!empty($heading))
                        {!! $heading !!}
                    @else
                        <h1>{{ $title }}</h1>
                    @endif
                    @isset($edit_link)
                        <div class="guide-actions">
                            <a href="{{ $edit_link }}" target="_blank" rel="noopener">
                                <x-icon name="edit"/> Edit this page
                            </a>
                            <a href="{{ $currentPath }}.md">
                                <x-icon name="markdown"/> View Markdown
                            </a>
                        </div>
                    @endisset
                </div>
                @include('partials.guide-illustration')
            </header>

            @if (!empty($toc))
                <nav class="guide-outline" aria-label="On this page" x-data="{ expanded: false }"
                     @keydown.escape="expanded = false" @click="if ($event.target.closest('a')) expanded = false">
                    <div class="outline-title"><x-icon name="list"/> On this page</div>
                    <button class="outline-toggle" :aria-expanded="expanded" aria-controls="outline-links"
                            @click="expanded = !expanded">
                        <x-icon name="list"/> On this page <x-icon name="chevron"/>
                    </button>
                    <div id="outline-links">{!! $toc !!}</div>
                </nav>
            @endif

            <article class="docs_main">
                @unless ($currentVersion == 'main' || version_compare($currentVersion, DEFAULT_VERSION) >= 0)
                    <blockquote>
                        <p><strong>Older version</strong>
                            You're browsing the documentation for an old version of Mage-OS.
                            Consider upgrading your project to
                            <a href="{{ route('docs.version', DEFAULT_VERSION) }}">Mage-OS {{ DEFAULT_VERSION }}</a>.
                        </p>
                    </blockquote>
                @endunless

                @if ($currentVersion == 'master' || version_compare($currentVersion, DEFAULT_VERSION) > 0)
                    <blockquote>
                        <p><strong>Upcoming version</strong>
                            The documentation and features of this release are subject to change.
                        </p>
                    </blockquote>
                @endif

                {!! $content !!}

                <x-accessibility.contributors :contributors="$contributors"/>
            </article>
        </main>
    </div>
@stop
