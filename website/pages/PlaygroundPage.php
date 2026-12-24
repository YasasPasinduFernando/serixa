<?php

declare(strict_types=1);

namespace App;

use Serixa\Calendar\Component\MiniCalendar;
use Serixa\Calendar\Theme\CalendarTheme;
use Serixa\Charts\Component\BarChart;
use Serixa\Charts\Dataset\Dataset;
use Serixa\Charts\Dataset\Series;
use Serixa\Charts\Theme\ChartsTheme;
use Serixa\Component\Button;
use Serixa\Component\Card;
use Serixa\Component\Column;
use Serixa\Component\Container;
use Serixa\Component\Dropdown;
use Serixa\Component\DropdownItem;
use Serixa\Component\Form;
use Serixa\Component\Grid;
use Serixa\Component\Input;
use Serixa\Component\Label;
use Serixa\Component\Modal;
use Serixa\Component\Popover;
use Serixa\Component\Row;
use Serixa\Component\Tab;
use Serixa\Component\Tabs;
use Serixa\Component\Text;
use Serixa\Component\Toast;
use Serixa\Document\Document;
use Serixa\Icons\Component\Icon;
use Serixa\Theme\DefaultTheme;
use Serixa\Theme\ThemeManager;

/**
 * Interactive widget showcase — live v2.0.0 SERIXA widgets + progressive runtime.
 */
final class PlaygroundPage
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

        ThemeManager::set(new CalendarTheme(new ChartsTheme(new DefaultTheme())));

        $widgets = Card::make()
            ->title('Buttons & Icons')
            ->child(
                Row::make([
                    Button::make('Primary')->primary(),
                    Button::make('Secondary')->secondary(),
                    Button::make('Ghost')->ghost(),
                    Icon::make('home')->size('lg')->color('primary'),
                    Icon::make('funnel')->size('lg')->color('secondary'),
                ])->gap(3)->alignCenter()->wrap(),
            );

        $forms = Card::make()
            ->title('Forms & CSRF')
            ->child(
                Form::make()->method('GET')->action('?page=playground')->csrf('demo-csrf-token')->child(
                    Column::make([
                        Label::make('Email')->for('pg-email'),
                        Input::make()->id('pg-email')->name('email')->type('email')->placeholder('you@example.com'),
                        Button::make('Submit')->primary()->type('submit'),
                    ])->gap(2),
                ),
            );

        $overlays = Card::make()
            ->title('Interactive Overlays (serixa.js v2.0.0)')
            ->child(
                Column::make([
                    Text::make('Test Dropdown visibility, Modal focus trapping, Popover toggle, and Toast timers.')->size('sm')->tone('muted'),
                    Row::make([
                        Button::make('Open modal')->primary()->attribute('data-serixa-open-modal', 'pg-modal'),
                        Button::make('Show toast')->secondary()->attribute('data-serixa-show-toast', 'pg-toast'),
                        Dropdown::make()
                            ->trigger(Button::make('Actions')->ghost())
                            ->items([
                                DropdownItem::make('Widget tree')->href('?page=docs-widget-tree'),
                                DropdownItem::make('Upgrade guide')->href('?page=docs-upgrade-v2'),
                            ]),
                        Popover::make()
                            ->ariaLabel('Progressive enhancement info')
                            ->trigger(Button::make('Info')->secondary())
                            ->content(Text::make('Triggers remain visible cleanly when panels close.')),
                    ])->gap(3)->alignCenter()->wrap(),
                ])->gap(3),
            );

        $tabs = Card::make()
            ->title('Tabs & Switching')
            ->child(
                Tabs::make()
                    ->tab(Tab::make('Overview')->content(Text::make('Compose layouts in PHP without client hydration.')->tone('muted'))->active())
                    ->tab(Tab::make('Grid')->content(Text::make('Responsive Grid::make()->columns([\'base\' => 1, \'lg\' => 2]).')->tone('muted')))
                    ->tab(Tab::make('Dark Mode')->content(Text::make('Synced across .dark and [data-theme="dark"] selectors.')->tone('muted'))),
            );

        $calendar = Card::make()
            ->title('Calendar')
            ->child(MiniCalendar::make()->selected('2026-12-24'));

        $charts = Card::make()
            ->title('Charts (SSR SVG + Accessible Table)')
            ->child(
                BarChart::make()
                    ->labels(['Mon', 'Tue', 'Wed', 'Thu', 'Fri'])
                    ->dataset(
                        Dataset::make()->addSeries(Series::make('Visits')->values([12, 19, 8, 15, 22])),
                    )
                    ->legend(),
            );

        $modalNode = Modal::make()
            ->id('pg-modal')
            ->title('SERIXA v2.0.0 Modal')
            ->size('md')
            ->body(Text::make('Focus stays trapped inside this dialog and Escape closes the topmost overlay.'))
            ->footer(Button::make('Done')->primary()->attribute('data-serixa-close', true));

        $toastNode = Toast::make()
            ->id('pg-toast')
            ->message('SERIXA v2.0.0 client runtime active.')
            ->tone('success')
            ->duration(3500)
            ->open(false);

        $page = Container::make(
            Column::make([
                Column::make([
                    Text::make('Playground')->as('h1')->size('2xl')->weight('bold'),
                    Text::make('Live SERIXA v2.0.0 widgets — framework Grid, forms, overlays, icons, charts, and calendar.')->tone('muted'),
                ])->gap(2)->alignStart(),
                Grid::make([$widgets, $forms, $overlays, $tabs])->columns(['base' => 1, 'lg' => 2])->gap(5)->fill(),
                $charts,
                $calendar,
                $modalNode,
                $toastNode,
            ])->gap(6)->alignStretch(),
        )->maxWidth('xl')->padding('lg')->class('site-section-container');

        return SiteLayout::wrap('playground', $page, 'Playground');
    }
}
