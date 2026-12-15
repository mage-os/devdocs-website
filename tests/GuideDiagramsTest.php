<?php

declare(strict_types=1);

use App\Markdown\GithubFlavoredMarkdownConverter;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Symfony\Component\DomCrawler\Crawler;

final class GuideDiagramsTest extends TestCase
{
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        $app['config']->set('torchlight.token', null);

        return $app;
    }

    public function test_diagrams_render_both_layouts_and_share_symbols_without_changing_the_outline(): void
    {
        $markdown = "# Example\n\n[TOC]\n\n## Steps\n\n";
        $views = glob(resource_path('views/diagrams/*.blade.php'));
        self::assertNotEmpty($views);

        foreach ($views as $file) {
            $name = basename($file, '.blade.php');
            $markdown .= "```text diagram=$name\nPlain text alternative\n```\n\n";
        }

        $guide = (new GithubFlavoredMarkdownConverter())->convertGuide($markdown);
        $body = new Crawler($guide['content']);
        self::assertStringContainsString('href="#content-steps"', $guide['toc']);
        self::assertCount(0, $body->filter('pre'));
        self::assertCount(count($views), $body->filter('figure[data-diagram]'));
        foreach ($body->filter('figure') as $figure) {
            self::assertSame('diagram-'.$figure->getAttribute('data-diagram'), $figure->getAttribute('id'));
            $drawing = new Crawler($figure);
            self::assertNotEmpty($drawing->filter('[role="img"]')->attr('aria-label'));
            self::assertCount(0, $drawing->filter('[role="img"] input'));
            $controls = $drawing->filter('input');
            if ($controls->count()) {
                self::assertCount($controls->count(), $drawing->filter('figcaption label input[type="checkbox"][role="switch"]'));
                self::assertCount(1, $drawing->filter('figcaption [aria-live="polite"]'));
                foreach ($drawing->filter('figcaption label') as $label) {
                    self::assertNotSame('', trim($label->textContent));
                }
            }
        }
        self::assertCount(count($views), $body->filter('[role="img"][aria-label] > svg.wide'));
        self::assertCount(count($views), $body->filter('[role="img"][aria-label] > svg.compact'));

        $ids = $body->filter('[id]')->extract(['id']);
        self::assertSame($ids, array_unique($ids));
        foreach ($body->filter('use')->extract(['href']) as $reference) {
            self::assertContains(substr($reference, 1), $ids);
        }
    }

    public function test_unknown_names_and_other_languages_keep_their_escaped_code(): void
    {
        $converter = new GithubFlavoredMarkdownConverter();
        foreach (['text', 'text diagram=future-figure', 'text diagram=../partials.footer', 'php diagram=plugin-order'] as $info) {
            $guide = $converter->convertGuide("```$info\n<example>\n```");
            self::assertStringContainsString('&lt;example&gt;', $guide['content']);
            self::assertStringNotContainsString('<svg', $guide['content']);
        }
    }
}
