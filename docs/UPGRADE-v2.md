# Upgrade Guide — SERIXA v1.x to v2.0.0

## Requirements

- **PHP `^8.2`** (tested on PHP 8.2 & 8.3; `ext-json`, `ext-mbstring` required; `ext-dom` / `ext-xmlwriter` required for dev test tooling)
- **Composer 2**

## Step-by-Step Upgrade

1. Update your root `composer.json` constraint to `"serixa/framework": "^2.0"` (and `"serixa/cli": "^2.0"` if installed), then run `composer update`.
2. Recompile offline CSS and update the browser runtime script:
   ```bash
   vendor/bin/serixa build
   ```
   Verify `public/assets/serixa.css` and `public/assets/runtime/serixa.js` report runtime version `2.0.0`.
3. Replace any inline DOM event attributes (`->attribute('onclick', ...)`) with progressive handlers (`->onClick('handlerName')` + `window.Serixa.register('handlerName', ...)`).
4. Review any calls to `Text::make(...)->as($tag)` — only semantic inline/heading/text tags are now allowed (`p`, `span`, `div`, `h1`–`h6`, `label`, `strong`, `em`, `small`, `code`, `pre`, `blockquote`, `cite`, `time`, `mark`, `abbr`, `del`, `ins`, `sub`, `sup`, `figcaption`, `li`, `dt`, `dd`, `caption`, `summary`).
5. Review any selectors assuming `id()` or `attribute()` passed to composite widgets (`Scaffold`, `PageHeader`, `StatCard`, `DataTable`, `Pagination`, `Toolbar`, `EmptyState`, `ActivityItem`, `Metric`, `Logo`) also appeared on inner wrapper elements — attributes now belong strictly to the widget root.

## Breaking Changes from v1.x

1. **`AttributeBag` rejects inline event attributes and `srcdoc`**: Attributes matching `on*` (e.g., `onclick`, `onload`, `onerror`) and `srcdoc` now throw `InvalidArgumentException`. Non-raster `data:` URLs (such as `data:image/svg+xml` or `data:text/html` on `src`/`poster`) are also rejected; safe raster formats (`png`, `jpeg`, `gif`, `webp`, `avif`) remain allowed on `src`/`poster`.
2. **`Text::as()` enforces a semantic tag allowlist**: Arbitrary tags such as `script`, `iframe`, `style`, or `img` now throw `InvalidArgumentException`.
3. **`Logo::href()` & `BrandLogo::href()` URL validation**: `href` values now flow through `AttributeBag` validation and reject `javascript:`, `vbscript:`, and `data:` schemes.
4. **Multi-node chrome attribute isolation**: Inner child tags inside composite widgets no longer inherit the parent widget's `id`, user `class`, custom attributes, or ARIA state.
5. **`Pagination` current page ARIA state**: The active current page omits `aria-disabled="true"` (retaining `aria-current="page"`).
6. **CLI `serixa new` default dependency**: `serixa new` now scaffolds `"serixa/framework": "^2.0"` for Packagist instead of a machine-local `path` repository; pass `--local` inside monorepo checkouts.
7. **Dark mode selectors**: `ThemeCompiler` and `DefaultTheme` emit dark rules targeting both `.dark` and `[data-theme="dark"]`, including ghost buttons and interactive tabs.

## New Features Ready to Adopt

- **`Serixa\Component\Grid`**: Responsive CSS grid (`columns(['base' => 1, 'md' => 2, 'lg' => 3])`, `gap()`, `fill()`).
- **`Widget::when()`**, **`Row::wrap()`**, **`Link::primary()` / `secondary()` / `ghost()` / `size()`**, **`Modal::size('sm'|'md'|'lg'|'xl')`**, **`Toast::duration()` / `dismissible()`**, and **`Form::csrf($token)`**.
- **`Document::colorMode('dark'|'light'|'system')`** & **`Document::theme($customTheme)`** scoped cleanly inside `DocumentRenderer` via **`ThemeManager::withTheme()`**.
- **`CustomTheme`** composable theme decorator + **`ThemeCompiler::withTokenOverrides()`**.
