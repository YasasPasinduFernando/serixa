<?php

declare(strict_types=1);

namespace App\Examples;

use Serixa\Component\Badge;
use Serixa\Component\Card;
use Serixa\Component\Column;
use Serixa\Component\Grid;
use Serixa\Component\Text;
use Serixa\Document\Document;

final class BlogExamplePage extends ExamplePage
{
    /**
     * @param array<string, mixed> $query
     */
    public static function document(array $query = []): Document
    {
        unset($query);

        $latest = Card::make()
            ->title('Latest post')
            ->child(
                Column::make([
                    Text::make('SERIXA v2.0.0 — The Modern PHP UI Ecosystem')->weight('semibold'),
                    Text::make('Security hardening, dark mode theme fixes, responsive Grid, and Packagist-ready Composer tooling.')->tone('muted')->size('sm'),
                    Badge::make('Published')->color('success'),
                ])->gap(2)->alignStart(),
            );

        $categories = Card::make()
            ->title('Categories')
            ->child(Text::make('Guides · Releases · Architecture · Accessibility')->tone('muted'));

        return self::showcase(
            'examples-blog',
            'Blog Showcase',
            'Content-focused layout inspired by the official blog starter.',
            [
                Grid::make([$latest, $categories])->columns(['base' => 1, 'md' => 2])->gap(5)->fill(),
                self::metric('Published articles', '128'),
            ],
        );
    }
}
