<?php

declare(strict_types=1);

namespace App;

/**
 * Public SERIXA v2.0.0 package catalog shown on the Packages page and homepage.
 *
 * @phpstan-type PackageEntry array{
 *     name: string,
 *     title: string,
 *     description: string,
 *     href: string,
 *     tier: 'core'|'ui'|'devtools',
 *     maturity: 'v2.0.0'|'companion'
 * }
 */
final class PackageCatalog
{
    private function __construct()
    {
    }

    /**
     * @return list<PackageEntry>
     */
    public static function all(): array
    {
        return array_merge(
            self::core(),
            self::uiKits(),
            self::devtools(),
        );
    }

    /**
     * Featured packages for the homepage.
     *
     * @return list<PackageEntry>
     */
    public static function featured(int $limit = 6): array
    {
        return array_slice(self::all(), 0, $limit);
    }

    /**
     * @return array<string, list<PackageEntry>>
     */
    public static function grouped(): array
    {
        $groups = [
            'Core' => [],
            'UI Kits' => [],
            'Developer Tools' => [],
        ];

        foreach (self::all() as $package) {
            $label = match ($package['tier']) {
                'core' => 'Core',
                'ui' => 'UI Kits',
                'devtools' => 'Developer Tools',
            };
            $groups[$label][] = $package;
        }

        return $groups;
    }

    /**
     * @return list<PackageEntry>
     */
    private static function core(): array
    {
        return [
            self::entry(
                'serixa/framework',
                'Framework',
                'SSR widget engine — Grid, Document, Renderer, ThemeManager, CustomTheme, StyleCompiler, and progressive runtime serixa.js v2.0.0.',
                DocsCatalog::href('introduction'),
                'core',
                'v2.0.0',
            ),
        ];
    }

    /**
     * @return list<PackageEntry>
     */
    private static function uiKits(): array
    {
        return [
            self::entry('serixa/icons', 'Icons', 'Inline SVG icon widgets with Heroicons, Feather, and Lucide alias packs.', DocsCatalog::href('icons'), 'ui', 'companion'),
            self::entry('serixa/forms', 'Forms', 'Typed FormBuilder, FormBinder, RequestData, CSRF helpers, and Validator.', DocsCatalog::href('forms'), 'ui', 'companion'),
            self::entry('serixa/admin', 'Admin', 'Admin AppShell, Sidebar, TopBar, MetricCard, MetricGrid, Page composer, and RowActions.', DocsCatalog::href('admin'), 'ui', 'companion'),
            self::entry('serixa/charts', 'Charts', 'SSR SVG charts (Line, Bar, Area, Pie, Donut, Heatmap, Timeline) with accessible table fallbacks.', DocsCatalog::href('charts'), 'ui', 'companion'),
            self::entry('serixa/calendar', 'Calendar', 'Month, week, day, timeline, and mini-calendar widgets with theme integration.', DocsCatalog::href('calendar'), 'ui', 'companion'),
            self::entry('serixa/auth-ui', 'Auth UI', 'Login, register, password reset, and profile UI surfaces — semantic HTML only.', DocsCatalog::href('packages'), 'ui', 'companion'),
        ];
    }

    /**
     * @return list<PackageEntry>
     */
    private static function devtools(): array
    {
        return [
            self::entry('serixa/cli', 'CLI', 'Scaffolding & build tooling: serixa new (^2.0 Packagist or --local), make:*, build, docs, doctor, profile.', DocsCatalog::href('cli'), 'devtools', 'v2.0.0'),
            self::entry('serixa/devtools', 'DevTools', 'Development-only widget tree inspectors, collectors, and debug overlays.', DocsCatalog::href('devtools'), 'devtools', 'companion'),
        ];
    }

    /**
     * @param 'core'|'ui'|'devtools' $tier
     * @param 'v2.0.0'|'companion' $maturity
     * @return PackageEntry
     */
    private static function entry(
        string $name,
        string $title,
        string $description,
        string $href,
        string $tier,
        string $maturity,
    ): array {
        return compact('name', 'title', 'description', 'href', 'tier', 'maturity');
    }
}
