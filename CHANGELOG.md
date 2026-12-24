# Changelog

All notable changes to the **SERIXA** open-source ecosystem are documented in this file.
See [framework/CHANGELOG.md](framework/CHANGELOG.md) for package-level framework release entries and [docs/UPGRADE-v2.md](docs/UPGRADE-v2.md) for migration guidance.

## [2.0.0] — 2026-12-24

### Added
- `Serixa\Serixa` (`VERSION = '2.0.0'`, `MIN_PHP = '8.2.0'`) and `StyleCompiler` manifest version parity.
- `Serixa\Component\Grid` responsive layout container with `columns()` (`1..12` or breakpoint map `base|sm|md|lg|xl|2xl`), `gap()`, and `fill()`, registered in `WidgetRegistry`.
- `Widget::when()` conditional builder, `Row::wrap()`, `Link` button variants (`primary()`, `secondary()`, `ghost()`, `variant()`, `size()`), `Modal::size('sm'|'md'|'lg'|'xl')`, `Toast::duration()` & `dismissible()`, and `Form::csrf()`.
- `CustomTheme` composable decorator, `ThemeManager::withTheme()`, `ThemeCompiler::withTokenOverrides()`, `Document::colorMode()` & `Document::theme()` scoped in `DocumentRenderer`, and `StateManager::withInstance()` / `RenderContext::stateManager()`.
- `cli` v2.0.0 with default Packagist `"serixa/framework": "^2.0"` scaffolding (`--local` flag for local monorepo path repositories) and `Serixa::VERSION` reporting in `doctor`.
- Companion package improvements: `charts` `labels()` preservation in `Chart::dataset()`, `icons` `funnel`/`video-camera`/`identification` aliases, and `admin` `Page::children()` alias.
- Release safety validation and clean public export tooling (`tools/release/safety-check.php`, `tools/release/export-public.php`).

### Fixed
- **Client Runtime (`serixa.js` v2.0.0)**: prevented `DropdownModule` and `PopoverModule` from setting `hidden` on the root wrapper (which hid triggers); added ordered `overlayStack` `Escape` closing for Modal & Drawer; escaped selector IDs with `CSS.escape`; added per-toast timers (`data-serixa-duration`) and `[data-serixa-toast-dismiss]`.
- **Tabs & Dark Mode**: compiled `[data-serixa-tab][aria-selected="true"]` / `[aria-selected="false"]` styling across light/dark modes and added dark variants across ghost buttons, links, semantic text, stat cards, metrics, pagination links, spinners, progress bars, alerts/toasts, tooltips, and danger dropdown items.
- **Attribute Isolation & A11y**: converted nested chrome elements across 12 composite widgets to `buildStructuralAttributeString()`; removed `aria-disabled="true"` from `Pagination` current page; added `pl-10` spacing on `SearchField` when an icon is set; cleaned UTF-8 mojibake comments.

### Security & Breaking Changes
- `AttributeBag` rejects `on*` inline handlers, `srcdoc`, and non-raster `data:` URLs (`data:image/svg+xml`, `data:text/html`) while extending URL scheme checks to `poster`, `cite`, and `background`.
- `Text::as()` enforces a semantic HTML tag allowlist.
- `Logo::href()` and `auth-ui` `BrandLogo::href()` validate links through `AttributeBag`.
- `Script::jsonLd()` escapes `</script` and `<!--`.
- Upgraded `symfony/filesystem` dev dependency to `7.4.27` (`CVE-2026-135803`).
