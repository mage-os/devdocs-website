<?php

namespace App\Markdown;

use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\HtmlBlock;

final class GuideDiagrams
{
    public function __invoke(DocumentParsedEvent $event): void
    {
        $needsSymbols = true;

        foreach ($event->getDocument()->children() as $node) {
            if (! $node instanceof FencedCode
                || ! preg_match('/\Atext diagram=([a-z][a-z0-9-]*)\z/', $node->getInfo() ?? '', $match)) {
                continue;
            }

            // The docs and website deploy separately. Keep the text until the drawing ships.
            $name = $match[1];
            if (! view()->exists('diagrams.'.$name)) {
                continue;
            }

            $html = $needsSymbols ? view('partials.diagram-symbols')->render() : '';
            $needsSymbols = false;
            $diagram = new HtmlBlock(HtmlBlock::TYPE_6_BLOCK_ELEMENT);
            $diagram->setLiteral($html.view('diagrams.'.$name, compact('name'))->render());
            $node->replaceWith($diagram);
        }
    }
}
