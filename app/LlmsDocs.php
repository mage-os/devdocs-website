<?php

namespace App;

use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Yaml\Yaml;

/**
 * Builds the plain-text views of the documentation for AI assistants:
 * the llms.txt index, the llms-full.txt file and the Markdown source of a page.
 */
class LlmsDocs
{
    public const TITLE = 'Mage-OS developer documentation';

    public const SUMMARY = 'Developer documentation for Mage-OS, a community distribution of Magento Open Source. '
        .'Every page is available as Markdown: add .md to the page URL.';

    /**
     * How long the generated files are cached, in seconds.
     */
    protected const CACHE_SECONDS = 60;

    public function __construct(protected Filesystem $files, protected Cache $cache)
    {
    }

    /**
     * The llms.txt index: every page of the navigation with its title and description.
     */
    public function index(string $version): ?string
    {
        return $this->cache->remember('llms.'.$version.'.index', self::CACHE_SECONDS, function () use ($version) {
            $sections = $this->navigation($version);

            if ($sections === []) {
                return null;
            }

            $out = '# '.self::TITLE."\n\n> ".self::SUMMARY."\n\n";
            $out .= 'The full documentation in one file: '.url('/llms-full.txt')."\n";

            foreach ($sections as $section => $slugs) {
                $lines = [];

                foreach ($slugs as $slug) {
                    $page = $this->page($version, $slug);

                    if ($page === null) {
                        continue;
                    }

                    $line = '- ['.$page['title'].']('.url('/docs/'.$version.'/'.$slug.'.md').')';

                    if ($page['description'] !== '') {
                        $line .= ': '.$page['description'];
                    }

                    $lines[] = $line;
                }

                if ($lines !== []) {
                    $out .= "\n## ".$section."\n\n".implode("\n", $lines)."\n";
                }
            }

            return $out;
        });
    }

    /**
     * Every page of the navigation in one file.
     */
    public function full(string $version): ?string
    {
        return $this->cache->remember('llms.'.$version.'.full', self::CACHE_SECONDS, function () use ($version) {
            $sections = $this->navigation($version);

            if ($sections === []) {
                return null;
            }

            $out = '# '.self::TITLE."\n\n> ".self::SUMMARY."\n";

            foreach ($sections as $section => $slugs) {
                foreach ($slugs as $slug) {
                    $page = $this->page($version, $slug);

                    if ($page === null) {
                        continue;
                    }

                    $out .= "\n---\n\nSource: ".url('/docs/'.$version.'/'.$slug)."\nSection: ".$section."\n\n"
                        .$page['body']."\n";
                }
            }

            return $out;
        });
    }

    /**
     * The Markdown source of one page, without front matter and with absolute links.
     */
    public function source(string $version, string $slug): ?string
    {
        $page = $this->page($version, $slug);

        return $page === null ? null : $page['body']."\n";
    }

    /**
     * The sections of documentation.md as section title => page slugs, in navigation order.
     *
     * @return array<string, list<string>>
     */
    protected function navigation(string $version): array
    {
        $path = base_path('resources/docs/'.$version.'/documentation.md');

        if (! $this->files->exists($path)) {
            return [];
        }

        $sections = [];
        $current = null;

        foreach (preg_split('/\R/', $this->files->get($path)) as $line) {
            if (preg_match('/^\s*-\s+##\s+(.+?)\s*$/', $line, $match)) {
                $current = $match[1];
                $sections[$current] ??= [];
            } elseif ($current !== null && preg_match('#\]\(/docs/\{\{version\}\}/([\w-]+)\)#', $line, $match)) {
                if (! in_array($match[1], $sections[$current], true)) {
                    $sections[$current][] = $match[1];
                }
            }
        }

        return $sections;
    }

    /**
     * @return array{title: string, description: string, body: string}|null
     */
    protected function page(string $version, string $slug): ?array
    {
        if (! preg_match('/^[\w-]+$/', $slug)) {
            return null;
        }

        $path = base_path('resources/docs/'.$version.'/'.$slug.'.md');

        if (! $this->files->exists($path)) {
            return null;
        }

        $markdown = $this->files->get($path);
        $description = '';

        if (preg_match('/\A---\R(.*?)\R---\R?/s', $markdown, $match)) {
            $markdown = substr($markdown, strlen($match[0]));

            try {
                $front = Yaml::parse($match[1]);
                $description = is_array($front) ? trim((string) ($front['description'] ?? '')) : '';
            } catch (\Throwable $e) {
                // A page with broken front matter is still listed, only without a description.
            }
        }

        // The table of contents placeholder means nothing outside the website.
        $markdown = preg_replace('/^\[TOC\]\R+/m', '', $markdown);
        $markdown = trim(str_replace(
            ['](/docs/{{version}}/', '{{version}}'],
            ['](' . url('/docs/'.$version).'/', $version],
            $markdown
        ));
        $title = preg_match('/^#\s+(.+?)\s*$/m', $markdown, $match) ? $match[1] : $slug;

        return [
            'title' => $title,
            'description' => preg_replace('/\s+/', ' ', $description),
            'body' => $markdown,
        ];
    }
}
