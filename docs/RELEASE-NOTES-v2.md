# SERIXA v2.0.0 — Release Notes

**Release Date:** 2026-12-24
**Suggested Tag:** `v2.0.0` — *The Modern PHP UI Ecosystem*

SERIXA v2.0.0 hardens HTML/attribute security across the rendering engine, fixes interactive client-runtime and dark-mode bugs discovered under real-browser QA, improves multi-node widget correctness, and adds cleanly scoped layout, theming, form, and CLI enhancements — while keeping SERIXA faithful to server-rendered PHP UIs without virtual-DOM hydration.

## Highlights & Enhancements

- **Security Hardening**:
  - `AttributeBag` rejects inline event handlers (`on*`), `srcdoc`, and unsafe `data:` URLs (`data:image/svg+xml`, `data:text/html`) while allowing safe raster image URIs on `src`/`poster`; URL scheme checks extended to `poster`, `cite`, and `background`.
  - `Text::as()` restricts rendered elements to a semantic HTML allowlist.
  - `Logo` and `auth-ui` `BrandLogo` validate `href` through `AttributeBag`.
  - `Script::jsonLd()` escapes `</script` and `<!--` sequences inside embedded JSON-LD.
  - Updated `symfony/filesystem` (`>= 7.4.27`) across framework, website, packages, and starters (`CVE-2026-135803`, `0` advisories remaining in `composer audit`).
- **Interactive Client Runtime (`serixa.js` v2.0.0) & Bug Fixes**:
  - Fixed **Dropdown** & **Popover** closing from hiding the entire widget root (including triggers) when `[hidden]` applies `display: none`.
  - Fixed **Tabs** client-side switching (`[data-serixa-tab][aria-selected="true"]` rules compiled in both `ThemeCompiler` and `serixa.css`).
  - Fixed **Modal** & **Drawer** Escape key handling via `overlayStack` ordering so only the topmost overlay closes, plus `CSS.escape()` selector safety.
  - Added toast timer cleanup, `data-serixa-duration`, and `[data-serixa-toast-dismiss]` support.
  - Fixed multi-node chrome `id`/attribute leakage across 12 composite widgets and fixed `Pagination` current page omitting `aria-disabled="true"`.
  - Added `hasIcon` spacing (`pl-10`) on `SearchField` with icons.
- **Theming & Dark Mode**:
  - Fixed missing `dark:*` contrast classes on ghost buttons, links, semantic text tones, stat cards, metrics, pagination links, empty states, activity items, spinners, progress bars, tooltips, and danger dropdown items.
  - Added `CustomTheme` composable decorator, `ThemeManager::withTheme()`, `ThemeCompiler::withTokenOverrides()`, and document-level `Document::colorMode()` + `Document::theme()` scoping.
- **Developer Ergonomics**:
  - `Serixa\Serixa::VERSION` (`2.0.0`) & `MIN_PHP` (`8.2.0`) constants.
  - `Grid` responsive layout component (registered in `WidgetRegistry`), `Row::wrap()`, `Widget::when()`, `Link` button variants (`primary()`, `secondary()`, `ghost()`, `size()`), `Modal::size()`, `Toast::duration()`/`dismissible()`, `Form::csrf()`, and `StateManager::withInstance()` / `RenderContext::stateManager()`.
  - Companion package fixes: `charts` `labels()` preservation across `dataset()`, `icons` missing aliases (`funnel`, `video-camera`, `identification`), `admin` `Page::children()` alias, and `cli` v2.0.0 with Packagist `^2.0` default scaffolding (`--local` for monorepo checkouts).

## Breaking Changes

See the full **[Upgrade Guide (v1.x → v2.0.0)](UPGRADE-v2.md)**.

## Supported PHP Versions & Known Limitations

- Requires **PHP 8.2+** (`^8.2`; verified on PHP 8.2.37 CLI Docker & PHP 8.3 syntax checks).
- Server-rendered first: interactive DOM behavior comes from progressive `serixa.js` modules (`StateManager` stays request/memory scoped; no SPA router or virtual DOM is shipped).
- Form submission persistence, database storage, and authentication sessions remain the responsibility of the host application.
