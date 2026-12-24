# Themes, Tokens & Dark Mode

Widgets never hard-code styling rules directly; instead they query `ThemeInterface::classes()` and `DesignToken` mappings.

## Default Theme & Light/Dark Support

`DefaultTheme` ships built-in light and dark class pairs across typography, form controls, ghost/secondary buttons, alerts, toasts, modals, drawers, dropdowns, tables, pagination, stats, and tabs.

Both `.dark` (Tailwind class mode) and `[data-theme="dark"]` selectors are supported in compiled CSS (`framework/assets/css/serixa.css` and `ThemeCompiler`).

```php
use Serixa\Component\{Button, Text};
use Serixa\Document\{Document, DocumentRenderer};

$doc = Document::make()
    ->title('Dark Workspace')
    ->colorMode('dark')
    ->body(Text::make('Ready')->as('h1'), Button::make('Cancel')->ghost());

echo DocumentRenderer::make()->render($doc);
```

## Composable Custom Themes (`CustomTheme`)

Decorate `DefaultTheme` (or any custom base theme) without duplicating every component mapping:

```php
use Serixa\Theme\{CustomTheme, ThemeManager};
use Serixa\Token\ColorToken;

$brandTheme = CustomTheme::extend()
    ->withToken(ColorToken::primary(), ['bg-teal-600', 'hover:bg-teal-700'])
    ->withComponent('button', static function (array $state, array $base): array {
        return array_merge($base, ['tracking-tight']);
    });

$html = ThemeManager::withTheme($brandTheme, static fn () => $widget->render());
```

`Document::make()->theme($brandTheme)` scopes `$brandTheme` cleanly to a single document render inside `DocumentRenderer` and restores the previous global theme immediately after rendering.

## Compiling Custom Token CSS (`ThemeCompiler`)

```php
use Serixa\Styling\ThemeCompiler;

$compiler = (new ThemeCompiler())->withTokenOverrides([
    'color.primary' => ['light' => '#0f766e', 'dark' => '#2dd4bf'],
    'radius.medium' => '0.5rem',
]);

$rules = $compiler->compile();
```
