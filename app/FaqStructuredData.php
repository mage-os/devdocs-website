<?php

namespace App;

use DOMElement;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Builds FAQPage structured data (https://schema.org/FAQPage) from a docs page.
 *
 * A page opts in with a "Frequently asked questions" H2. Every H3 below it is a
 * question, and everything up to the next H3 or H2 is its answer. The answers are
 * plain text, so the markup says exactly what the page shows.
 */
class FaqStructuredData
{
    public const HEADING = 'Frequently asked questions';

    /**
     * @param  string  $html  The rendered page.
     * @return array|null  The FAQPage, or null when the page has no FAQ section.
     */
    public static function fromHtml(string $html): ?array
    {
        $root = (new Crawler('<div>'.$html.'</div>'))->filterXPath('//body/div')->getNode(0);

        if (! $root instanceof DOMElement) {
            return null;
        }

        $questions = [];
        $inSection = false;

        foreach ($root->childNodes as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $text = static::text($node->textContent);

            if ($node->tagName === 'h2') {
                if ($inSection) {
                    break;
                }

                $inSection = strcasecmp($text, self::HEADING) === 0;
            } elseif ($inSection && $node->tagName === 'h3') {
                $questions[] = ['name' => $text, 'answer' => ''];
            } elseif ($inSection && $questions !== []) {
                $last = array_key_last($questions);
                $questions[$last]['answer'] = trim($questions[$last]['answer'].' '.$text);
            }
        }

        $questions = array_filter($questions, fn ($question) => $question['name'] !== '' && $question['answer'] !== '');

        if ($questions === []) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_values(array_map(fn ($question) => [
                '@type' => 'Question',
                'name' => $question['name'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $question['answer'],
                ],
            ], $questions)),
        ];
    }

    protected static function text(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
