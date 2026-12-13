<?php

namespace App;

use InvalidArgumentException;

/** Search only the published titles and headings in the existing navigation index. */
class DocsSearch
{
    public const NAME = 'search_mage_os_docs';
    private const MAX_LENGTH = 120;
    private const LIMIT = 6;

    public function __construct(private Documentation $docs)
    {
    }

    public static function tool(): array
    {
        return [
            'name' => self::NAME,
            'description' => 'Search Mage-OS guide titles and headings by keyword for section links and Markdown sources.',
            'inputSchema' => [
                'type' => 'object',
                'properties' => [
                    'query' => ['type' => 'string', 'minLength' => 1, 'maxLength' => self::MAX_LENGTH],
                ],
                'required' => ['query'],
                'additionalProperties' => false,
            ],
            'annotations' => ['readOnlyHint' => true],
        ];
    }

    public function search(mixed $query): string
    {
        if (! is_string($query) || mb_strlen($query) > self::MAX_LENGTH || ! preg_match('/[\pL\pN]/u', $query)) {
            throw new InvalidArgumentException('Use a keyword query of 1 to '.self::MAX_LENGTH.' characters.');
        }

        $phrase = mb_strtolower(trim($query));
        $terms = array_unique(preg_split('/[^\pL\pN]+/u', $phrase, -1, PREG_SPLIT_NO_EMPTY));
        $pages = $this->docs->indexArray(DEFAULT_VERSION)['pages'] ?? [];
        $matches = [];

        foreach ($pages as $slug => $page) {
            $title = $page['title'];
            $text = mb_strtolower($title.' '.$slug);
            $url = $page['url'];
            $score = 0;
            $anchor = '';
            $label = $title;

            if ($this->matches($terms, $text)) {
                $score = mb_strtolower($title) === $phrase ? 4 : 3;
            } else {
                foreach ($page['sections'] as $id => $section) {
                    $heading = mb_strtolower($section['title']);
                    if ($this->matches($terms, $text.' '.$heading)) {
                        $score = str_contains($heading, $phrase) ? 2 : 1;
                        $anchor = '#'.$id;
                        $label = $title.' — '.$section['title'];
                        break;
                    }
                }
            }

            if ($score) {
                $matches["- [$label]($url$anchor) ([Markdown]($url.md))"] = $score;
            }
        }

        arsort($matches);
        $results = array_slice(array_keys($matches), 0, self::LIMIT);

        return '# Search results for: "'.implode(' ', $terms)."\"\n\n".($results
            ? implode("\n", $results)
            : 'No matching titles or headings. Try fewer keywords or browse [the index]('.url('/llms.txt').').')."\n";
    }

    private function matches(array $terms, string $text): bool
    {
        foreach ($terms as $term) {
            if (! str_contains($text, $term)) {
                return false;
            }
        }

        return true;
    }
}
