<?php

declare(strict_types=1);

namespace App;

use App\Support\Markdown;
use Serixa\Component\Column;
use Serixa\Component\Text;
use Serixa\Document\Document;

/**
 * Renders a documentation page from the monorepo /docs markdown sources.
 */
final class DocPage
{
    private function __construct()
    {
    }

    /**
     * @param array<string, mixed> $query
     */
    public static function document(string $slug, array $query = []): Document
    {
        unset($query);
        $entry = DocsCatalog::find($slug);

        if ($entry === null) {
            return NotFoundPage::document();
        }

        $html = Markdown::fileToHtml(DocsCatalog::resolvePath($entry['source']));
        // The page chrome owns the sole document-level heading. Markdown source
        // titles become section headings so screen-reader navigation stays valid.
        $html = str_replace(['<h1>', '</h1>'], ['<h2>', '</h2>'], $html);

        // Remove redundant leading H2 when it repeats the page title or group kicker.
        $html = preg_replace_callback(
            '/^\s*<h2>(.*?)<\/h2>\s*/s',
            static function (array $m) use ($entry): string {
                $headingText = strtolower(trim(strip_tags($m[1])));
                $titleText = strtolower(trim($entry['title']));
                $groupText = strtolower(trim($entry['group']));

                return ($headingText === $titleText || $headingText === $groupText) ? '' : $m[0];
            },
            $html,
            1,
        ) ?? $html;

        $searchBox = new class () extends \Serixa\Component\Component {
            public function render(): string
            {
                return '<div class="docs-search" data-docs-search>'
                    . '<label class="docs-search__label" for="docs-search-input">Search docs</label>'
                    . '<input id="docs-search-input" class="docs-search__input" type="search" placeholder="Search documentation (e.g. Grid, CustomTheme, CSRF, CLI)..." autocomplete="off" aria-controls="docs-search-results" aria-expanded="false" />'
                    . '<div id="docs-search-results" class="docs-search__results" role="region" aria-label="Search results" hidden></div>'
                    . '</div>';
            }
        };

        $article = Column::make([
            $searchBox,
            Text::make($entry['title'])->as('h1')->size('2xl')->weight('bold'),
            Text::make($entry['group'])->as('p')->size('sm')->tone('muted'),
            ProseHtml::make($html),
        ])->gap(4)->alignStart()->fill();

        return DocsLayout::wrap($slug, $article, $entry['title']);
    }
}
