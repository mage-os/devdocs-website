@php
    $docs = '/docs/'.($currentVersion ?? DEFAULT_VERSION);
    $partners = [
        'run_as_root' => 'https://run-as-root.sh/',
        'Yireo' => 'https://www.yireo.com/',
        'Hyvä' => 'https://www.hyva.io/',
        'Amasty' => 'https://amasty.com/',
        'Elgentos' => 'https://elgentos.nl/',
        'maxcluster' => 'https://maxcluster.de/',
        'Aonach' => 'https://aonach.com/',
    ];
@endphp

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-main">
            <div class="footer-intro">
                <a class="brand" href="/">
                    <img width="46" height="23" src="/img/Mage-OSLogoMark.svg" alt="">
                    Mage-OS <span>DevDocs</span>
                </a>
                <p>Open source documentation for Mage-OS, written by the community.</p>
                <a class="footer-contribute" href="{{ $docs }}/contributing-to-mage-os">
                    <x-icon name="edit"/> Contribute to the docs
                </a>
            </div>
            <nav aria-label="Developer guides">
                <h2>Guides</h2>
                <a href="{{ $docs }}/overview-of-mage-os">What is Mage-OS?</a>
                <a href="{{ $docs }}/installation-guide">Installation</a>
                <a href="{{ $docs }}/getting-started-with-mage-os-development">Development</a>
                <a href="{{ $docs }}/production-deployment">Deployment</a>
            </nav>
            <nav aria-label="Developer resources">
                <h2>Resources</h2>
                <a href="{{ $docs }}/versions-and-updates">Versions and updates</a>
                <a href="{{ $docs }}/rest-apis">REST APIs</a>
                <a href="/graphql/index.html">GraphQL reference</a>
                <a href="https://github.com/mage-os/devdocs/issues">Report a docs issue <x-icon name="external"/></a>
            </nav>
            <nav aria-label="Mage-OS community">
                <h2>Community</h2>
                <a href="/team">Docs team</a>
                <a href="{{ $docs }}/how-to-get-help-and-support">Get help</a>
                <a href="https://mage-os.org/discord-channel/">Discord <x-icon name="external"/></a>
                <a href="https://github.com/mage-os">GitHub <x-icon name="external"/></a>
            </nav>
            <a class="back-to-top" href="#top"><x-icon name="up"/> Back to top</a>
        </div>

        <div class="footer-partners">
            <h2>Docs partners</h2>
            @foreach ($partners as $name => $url)
                <a href="{{ $url }}">{{ $name }}</a>
            @endforeach
        </div>
        <div class="footer-credits">
            <p>© 2022–{{ now()->year }} <a href="https://mage-os.org/">Mage-OS Association</a>.
                Magento® is a registered trademark of Adobe Inc. Mage-OS is not affiliated with Adobe or Magento Open Source.</p>
            <p>Based on <a href="https://laravel.com/docs">Laravel Docs</a> · Highlighting by
                @if (config('torchlight.token'))
                    <a href="https://torchlight.dev/">Torchlight</a>
                @else
                    <a href="https://prismjs.com/">Prism</a>
                @endif
            </p>
        </div>
    </div>
</footer>
