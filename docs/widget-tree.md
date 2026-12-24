# Widget Tree & Composition

SERIXA models every UI as an explicit, immutable-style PHP widget tree that renders directly to semantic HTML on the server.

## Core Layout & Surface Primitives

- `Row::make([...])->gap(4)->wrap()` — horizontal flex container with optional wrapping (`wrap()`), alignment (`alignStart()`, `alignCenter()`, `alignEnd()`), and justification (`spaceBetween()`, `spaceAround()`).
- `Column::make([...])->gap(4)->alignStart()` — vertical flex stack (`fill()` claims full width; `alignStretch()` stretches cards/sections).
- `Grid::make([...])->columns(['base' => 1, 'md' => 2, 'lg' => 3])->gap('md')->fill()` — responsive CSS Grid container accepting `1..12` columns or breakpoint maps (`base`, `sm`, `md`, `lg`, `xl`, `2xl`).
- `Container`, `Card`, `Padding`, `Center`, `Spacer`, `Expanded`, `SizedBox`, `Stack`, `Divider`.
- App chrome: `Scaffold`, `AppBar`, `Sidebar`, `MainContent`, `Footer`, `PageHeader`, `Toolbar`.

## Conditional Composition (`Widget::when()`)

```php
use Serixa\Component\{Button, Card, Grid, Link, Text};

$cards = [
    Card::make()->title('Core')->child(Text::make('SSR widgets')),
    Card::make()->title('Themes')->child(Text::make('Offline CSS tokens')),
    Card::make()->title('Runtime')->child(Text::make('Progressive JS modules')),
];

$grid = Grid::make($cards)
    ->columns(['base' => 1, 'md' => 2, 'lg' => 3])
    ->gap('lg')
    ->fill()
    ->when($isCompact, fn ($g) => $g->gap('sm'));

$cta = Link::make('Get started')
    ->href('/docs-installation/')
    ->primary()
    ->size('md');
```

## Render Pipeline Architecture

1. **BuildTreePass** — materializes `WidgetTree` from root/children (`childrenForTree()`).
2. **ResolveContextPass** — binds per-render `WidgetContext`.
3. **LifecyclePass** — runs `beforeMount()`, `mounted()`, `beforeRender()`.
4. **ThemeResolutionPass** — activates request-scoped `ThemeInterface` on `ThemeManager`.
5. **AccessibilityPass** — validates ARIA attributes and semantic landmarks.
6. **RenderPass** — produces semantic escaped HTML without template string soup.

## Multi-node Attribute Isolation

Composite chrome widgets (`ActivityItem`, `AppBar`, `Avatar`, `DataTable`, `EmptyState`, `Logo`, `Metric`, `PageHeader`, `Pagination`, `Scaffold`, `StatCard`, `Toolbar`) attach user-supplied `id`, `class`, custom attributes, and accessibility attributes strictly to their root element via `buildAttributeString()`, while inner structural nodes use `buildStructuralAttributeString()`.
