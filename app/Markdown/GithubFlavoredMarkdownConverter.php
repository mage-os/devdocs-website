<?php

namespace App\Markdown;

use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use League\CommonMark\Extension\CommonMark\Node\Block\Heading;
use League\CommonMark\Extension\TableOfContents\Node\TableOfContents;
use League\CommonMark\Extension\TableOfContents\TableOfContentsExtension;
use League\CommonMark\MarkdownConverter;
use League\CommonMark\Environment\Environment;
use Torchlight\Commonmark\V2\TorchlightExtension;
use League\CommonMark\Environment\EnvironmentInterface;
use League\CommonMark\Extension\Attributes\AttributesExtension;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\FrontMatter\FrontMatterExtension;
use League\CommonMark\Extension\FrontMatter\Output\RenderedContentWithFrontMatter;

/**
 * Converts GitHub Flavored Markdown to HTML.
 */
class GithubFlavoredMarkdownConverter extends MarkdownConverter
{
    /**
     * Create a new Markdown converter pre-configured for GFM
     *
     * @param  array<string, mixed>  $config
     */
    public function __construct(array $config = [])
    {
        $config['heading_permalink'] = [
            'html_class' => 'heading-permalink',
            'id_prefix' => 'content',
            'apply_id_to_heading' => true,
            'heading_class' => '',
            'fragment_prefix' => 'content',
            'insert' => 'before',
            'min_heading_level' => 1,
            'max_heading_level' => 3,
            'title' => 'Permalink',
            'symbol' => '',
            'aria_hidden' => false,
        ];
        $config['table_of_contents'] = [
            'html_class' => 'table-of-contents',
            'position' => 'placeholder',
            'style' => 'bullet',
            'min_heading_level' => 2,
            'max_heading_level' => 3,
            'normalize' => 'relative',
            'placeholder' => '[TOC]',
        ];
        $config['table'] = [
            'wrap' => [
                'enabled' => true,
                'tag' => 'div',
                'attributes' => ['class' => 'table-wrapper'],
            ],
        ];

        $environment = new Environment($config);
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new GithubFlavoredMarkdownExtension());
        $environment->addExtension(new AttributesExtension());
        // Resolve illustrated text fences before Torchlight collects code samples.
        $environment->addEventListener(DocumentParsedEvent::class, new GuideDiagrams(), 20);
        // Without a token, CommonMark emits escaped code with a language class for Prism.
        if (config('torchlight.token')) {
            $environment->addExtension(new TorchlightExtension());
        }
        $environment->addExtension(new HeadingPermalinkExtension());
        $environment->addExtension(new TableOfContentsExtension());
        $environment->addExtension(new FrontMatterExtension());

        parent::__construct($environment);
    }

    public function getEnvironment(): EnvironmentInterface
    {
        \assert($this->environment instanceof EnvironmentInterface);

        return $this->environment;
    }

    /**
     * Let the layout position the title and outline independently of the prose.
     * Parse once so CommonMark assigns the same permalinks to all three parts.
     *
     * @return array{heading: string, toc: string, content: string, frontendMatter: array}
     */
    public function convertGuide(string $markdown): array
    {
        $document = $this->markdownParser->parse($markdown);
        $heading = $toc = '';

        foreach ($document->children() as $node) {
            if ($node instanceof Heading && $node->getLevel() === 1 && $heading === '') {
                $heading = $this->htmlRenderer->renderNodes([$node]);
                $node->detach();
            } elseif ($node instanceof TableOfContents) {
                $toc = $this->htmlRenderer->renderNodes([$node]);
                $node->detach();
            }
        }

        $body = $this->htmlRenderer->renderDocument($document);

        return [
            'heading' => $heading,
            'toc' => $toc,
            'content' => $body->getContent(),
            'frontendMatter' => $body instanceof RenderedContentWithFrontMatter ? $body->getFrontMatter() : [],
        ];
    }
}
