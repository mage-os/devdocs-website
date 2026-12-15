<?php

namespace App\Markdown;

use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\HtmlBlock;

final class GuideDiagrams
{
    public function __invoke(DocumentParsedEvent $event): void
    {
        $diagrams = [];

        foreach ($event->getDocument()->children() as $node) {
            if (! $node instanceof FencedCode) {
                continue;
            }

            if (isset($diagrams['extension-ci']) && $node->getInfo() === 'yaml') {
                $this->addEcosystemWorkflow($node);
                continue;
            }

            if (! preg_match('/\Atext diagram=([a-z][a-z0-9-]*)\z/', $node->getInfo() ?? '', $match)) {
                continue;
            }

            // The docs and website deploy separately. Keep the text until the drawing ships.
            $name = $match[1];
            if (! view()->exists('diagrams.'.$name)) {
                continue;
            }

            $html = $diagrams ? '' : view('partials.diagram-symbols')->render();
            $diagrams[$name] = true;
            $node->replaceWith($this->html($html.view('diagrams.'.$name, compact('name'))->render()));
        }
    }

    private function addEcosystemWorkflow(FencedCode $workflow): void
    {
        $source = $workflow->getLiteral();
        if (! str_contains($source, 'graycoreio/github-actions-magento2/.github/workflows/check-extension.yaml@')) {
            return;
        }

        // Each ecosystem matrix entry supplies its own repository. Apply both edits or neither.
        $source = preg_replace('/^( +project: )mage-os$/m', '${1}ecosystem', $source, -1, $projects);
        $source = preg_replace('~^ +magento_repository: https://repo\.mage-os\.org/\n~m', '', $source, -1, $repositories);
        if ($projects !== 1 || $repositories !== 1) {
            return;
        }

        // Keep both examples in the normal syntax highlighting and copy pipeline.
        $ecosystem = new FencedCode($workflow->getLength(), $workflow->getChar(), $workflow->getOffset());
        $ecosystem->setInfo('yaml');
        $ecosystem->setLiteral($source);
        $workflow->insertBefore($this->html('<div class="extension-ci-workflow">'));
        $workflow->insertAfter($ecosystem);
        $ecosystem->insertAfter($this->html('</div>'));
    }

    private function html(string $html): HtmlBlock
    {
        $block = new HtmlBlock(HtmlBlock::TYPE_6_BLOCK_ELEMENT);
        $block->setLiteral($html);

        return $block;
    }
}
