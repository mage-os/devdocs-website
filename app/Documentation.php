<?php

namespace App;

use Illuminate\Support\Str;
use Illuminate\Filesystem\Filesystem;
use League\CommonMark\Normalizer\SlugNormalizer;
use App\Markdown\GithubFlavoredMarkdownConverter;
use Carbon\CarbonInterval;
use Illuminate\Contracts\Cache\Repository as Cache;
use Symfony\Component\DomCrawler\Crawler;

class Documentation
{
    /**
     * The filesystem implementation.
     *
     * @var \Illuminate\Filesystem\Filesystem
     */
    protected $files;

    /**
     * The cache implementation.
     *
     * @var \Illuminate\Contracts\Cache\Repository
     */
    protected $cache;

    /**
     * Create a new documentation instance.
     *
     * @param  \Illuminate\Filesystem\Filesystem  $files
     * @param  \Illuminate\Contracts\Cache\Repository  $cache
     * @return void
     */
    public function __construct(Filesystem $files, Cache $cache)
    {
        $this->files = $files;
        $this->cache = $cache;
    }

    /**
     * Group the links in documentation.md by heading, in source order.
     *
     * @param  string  $version
     * @return array<string, array<string, string>> Section => URL => label
     */
    public function navigation(string $version): array
    {
        return $this->cache->remember('docs.navigation.'.$version, 5, function () use ($version) {
            $path = base_path('resources/docs/'.$version.'/documentation.md');

            if (! $this->files->exists($path)) {
                return [];
            }

            $html = (new GithubFlavoredMarkdownConverter())->convert($this->files->get($path));
            $index = new Crawler($this->replaceLinks($version, $html));
            $sections = [];

            foreach ($index->filterXPath('//li[h2]') as $group) {
                $section = new Crawler($group);
                $title = $section->filterXPath('*/h2')->text();
                foreach ($section->filterXPath('*/ul/li/a') as $link) {
                    $sections[$title][$link->getAttribute('href')] = $link->textContent;
                }
            }

            return $sections;
        });
    }

    /**
     * Get the URL to edit the documentation.
     *
     * @param  string  $version
     * @param  string  $page
     * @return string
     */
    public function getEditUrl($version, $page)
    {
        $baseEditUrl = 'https://github.com/mage-os/devdocs/edit';

        // Assuming page paths correspond with file paths in the repository,
        // and that all files are .md (Markdown) files.
        return "{$baseEditUrl}/{$version}/{$page}.md";
    }


    /**
     * Get the given documentation page.
     *
     * @param  string  $version
     * @param  string  $page
     * @return array|null
     */
    public function get($version, $page)
    {

        return $this->cache->remember('docs.guide.'.$version.'.'.$page, 5, function () use ($version, $page) {
            $path = base_path('resources/docs/'.$version.'/'.$page.'.md');

            if ($this->files->exists($path)) {
                $guide = (new GithubFlavoredMarkdownConverter())->convertGuide($this->files->get($path));
                foreach (['heading', 'toc', 'content'] as $part) {
                    $guide[$part] = $this->replaceLinks($version, $guide[$part]);
                }

                return $guide;
            }

            return null;
        });
    }

    /**
     * Get the array based index representation of the documentation.
     *
     * @param  string  $version
     * @return array
     */
    public function indexArray($version)
    {
        return $this->cache->remember('docs.{'.$version.'}.index', CarbonInterval::hour(1), function () use ($version) {
            $path = base_path('resources/docs/'.$version.'/documentation.md');

            if (! $this->files->exists($path)) {
                return [];
            }

            return [
                'pages' => collect(explode(PHP_EOL, $this->files->get($path)))
                    ->map(fn ($line) => preg_match('#/docs/\{\{version\}\}/([\w-]+)#', $line, $match) ? $match[1] : null)
                    ->filter()
                    ->unique()
                    ->filter(fn ($page) => $this->sectionExists($version, $page))
                    ->mapWithKeys(function ($page) use ($version) {
                        $contents = $this->files->get(base_path('resources/docs/'.$version.'/'.$page.'.md'));
                        // Headings inside code blocks are not headings.
                        $markdown = preg_replace('/^(`{3,}|~{3,}).*?^\1\s*$/ms', '', $contents);
                        $slugs = new SlugNormalizer();

                        preg_match('/^# (?<title>.+)$/m', $markdown, $title);
                        preg_match_all('/^#{2,3} (?<titles>.+)$/m', $markdown, $sections);

                        return [
                            $page => [
                                'title' => trim($title['title'] ?? $page),
                                'url' => url('docs/'.$version.'/'.$page),
                                'sections' => collect($sections['titles'])
                                    ->map(fn ($heading) => trim(preg_replace('/\[([^\]]*)\]\([^)]*\)|[`*]/', '$1', $heading)))
                                    ->mapWithKeys(fn ($heading) => ['content-'.$slugs->normalize($heading) => ['title' => $heading]]),
                            ],
                        ];
                    }),
            ];
        });
    }

    /**
     * Replace the version place-holder in links.
     *
     * @param  string  $version
     * @param  string  $content
     * @return string
     */
    public static function replaceLinks($version, $content)
    {
        return str_replace('%7B%7Bversion%7D%7D', $version, $content);
    }

    /**
     * Check if the given section exists.
     *
     * @param  string  $version
     * @param  string  $page
     * @return boolean
     */
    public function sectionExists($version, $page)
    {
        return $this->files->exists(
            base_path('resources/docs/'.$version.'/'.$page.'.md')
        );
    }

    /**
     * Get the page that replaces a removed or renamed page.
     *
     * A chain of redirects is followed until it reaches a page that exists.
     *
     * @param  string  $version
     * @param  string  $page
     * @return string|null
     */
    public function getRedirect($version, $page)
    {
        $redirects = $this->getRedirects($version);
        $followed = [];

        while (isset($redirects[$page]) && ! isset($followed[$page])) {
            $followed[$page] = true;
            $page = $redirects[$page];

            if ($this->sectionExists($version, $page)) {
                return $page;
            }
        }

        return null;
    }

    /**
     * Get the redirects of a version, as old page => new page.
     *
     * The docs repository lists its removed and renamed pages in redirects.yml,
     * one "old-page: new-page" per line. The file is read line by line, so that
     * a mistake in one line never disables the other redirects.
     *
     * @param  string  $version
     * @return array
     */
    protected function getRedirects($version)
    {
        $path = base_path('resources/docs/'.$version.'/redirects.yml');

        if (! $this->files->exists($path)) {
            return [];
        }

        $redirects = [];

        foreach (preg_split('/\R/', $this->files->get($path)) as $line) {
            if (preg_match('/^([\w-]+):\s+([\w-]+)\s*$/', $line, $pages)) {
                $redirects[$pages[1]] = $pages[2];
            }
        }

        return $redirects;
    }

    /**
     * Determine which versions a page exists in.
     *
     * @param  string  $page
     * @return \Illuminate\Support\Collection
     */
    public function versionsContainingPage($page)
    {
        return collect(static::getDocVersions())
            ->filter(function ($title, $version) use ($page) {
                return $this->sectionExists($version, $page);
            });
    }

    /**
     * Get the publicly available versions of the documentation
     *
     * @return array
     */
    public static function getDocVersions()
    {
        return [
            'main' => 'Main',
            'develop' => 'Develop',
            '2.4.5' => '2.4.5',
        ];
    }
}
