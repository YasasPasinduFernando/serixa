<?php

declare(strict_types=1);

namespace App;

use Serixa\Component\Badge;
use Serixa\Component\Card;
use Serixa\Component\Column;
use Serixa\Component\Container;
use Serixa\Component\Grid;
use Serixa\Component\Link;
use Serixa\Component\Row;
use Serixa\Component\Text;
use Serixa\Document\Document;

/**
 * Official public v2.0.0 package catalog.
 */
final class PackagesPage
{
    private function __construct()
    {
    }

    /**
     * @param array<string, mixed> $query
     */
    public static function document(array $query = []): Document
    {
        unset($query);

        $sections = [];
        foreach (PackageCatalog::grouped() as $tier => $packages) {
            if ($packages === []) {
                continue;
            }

            $cards = [];
            foreach ($packages as $package) {
                $badgeText = $package['maturity'] === 'v2.0.0' ? 'v2.0.0' : 'Companion';
                $badgeColor = $package['maturity'] === 'v2.0.0' ? 'success' : 'primary';

                $cards[] = Card::make()
                    ->title($package['title'])
                    ->child(
                        Row::make([
                            Text::make($package['name'])->size('sm')->tone('muted'),
                            Badge::make($badgeText)->color($badgeColor),
                        ])->spaceBetween()->alignCenter(),
                    )
                    ->child(Text::make($package['description'])->tone('muted'))
                    ->child(Link::make('Documentation →')->href($package['href'])->class('card-link'))
                    ->class('package-card');
            }

            $sections[] = Column::make([
                Text::make($tier)->as('h2')->size('xl')->weight('bold'),
                Grid::make($cards)->columns(['base' => 1, 'md' => 2, 'lg' => 3])->gap(4)->fill(),
            ])->gap(3)->alignStretch();
        }

        $starters = Grid::make([
            self::starterCard('serixa/starter-admin', 'Admin Starter', 'Operational dashboard layout with Sidebar, TopBar, MetricGrid, and DataTable.', '?page=examples-admin'),
            self::starterCard('serixa/starter-blog', 'Blog Starter', 'Editorial layout, article feeds, category listings, and contact form patterns.', '?page=examples-blog'),
            self::starterCard('serixa/starter-crm', 'CRM Starter', 'Pipeline metrics, customer directory tables, and calendar activity views.', '?page=examples-crm'),
        ])->columns(['base' => 1, 'md' => 3])->gap(4)->fill();

        $sections[] = Column::make([
            Text::make('Official Starter Kits')->as('h2')->size('xl')->weight('bold'),
            Text::make('Complete scaffoldable starter repositories tested end-to-end with PHPUnit, PHPStan, and PHP-CS-Fixer.')->tone('muted'),
            $starters,
        ])->gap(3)->alignStretch();

        $page = Container::make(
            Column::make(array_merge([
                Column::make([
                    Badge::make('Official Packages · v2.0.0')->color('primary'),
                    Text::make('Packages')->as('h1')->size('2xl')->weight('bold'),
                    Text::make('Composer packages included in the public SERIXA v2.0.0 open-source ecosystem, plus verified starter kits.')
                        ->tone('muted'),
                ])->gap(2)->alignStart(),
            ], $sections))->gap(8)->alignStretch(),
        )->maxWidth('xl')->padding('lg')->class('site-section-container');

        return SiteLayout::wrap('packages', $page, 'Packages');
    }

    private static function starterCard(string $name, string $title, string $description, string $href): Card
    {
        return Card::make()
            ->title($title)
            ->child(Text::make($name)->size('sm')->tone('muted'))
            ->child(Text::make($description)->tone('muted'))
            ->child(Link::make('Preview pattern →')->href($href)->class('card-link'))
            ->class('package-card');
    }
}
