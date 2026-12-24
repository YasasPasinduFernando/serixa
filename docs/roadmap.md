# SERIXA Roadmap

SERIXA follows a strict server-first PHP architecture: clean semantic HTML, explicit component APIs, offline CSS compilation, and zero client-hydration bloat.

## Current Milestone: v2.0.0 (Shipped)

- Hardened HTML attribute security (`AttributeBag` inline-event / `srcdoc` / non-raster `data:` rejection, `Text::as()` semantic tag allowlist, `Logo`/`BrandLogo` URL scheme checks, `Script::jsonLd()` script-tag escaping).
- Multi-node attribute isolation across composite chrome widgets and accessible current-page semantics in `Pagination`.
- Fixed client runtime (`serixa.js` v2.0.0) Dropdown/Popover visibility, `overlayStack` Escape ordering, Toast duration/dismiss, and active Tab styling.
- Complete `DefaultTheme` dark-mode contrast support plus `CustomTheme`, `ThemeManager::withTheme()`, `ThemeCompiler::withTokenOverrides()`, and `Document::colorMode()` / `theme()`.
- Added `Serixa\Serixa`, `Grid`, `Widget::when()`, `Row::wrap()`, `Link` button variants, `Modal::size()`, `Toast::duration()`/`dismissible()`, `Form::csrf()`, and Packagist-ready `serixa/cli` v2.0.0.

## Next Focus Areas

- Publish and stabilize companion Composer packages (`icons`, `forms`, `admin`, `charts`, `calendar`, `auth-ui`, `cli`, `devtools`) under independent SemVer cadences.
- Expand starter templates and form/table recipes grounded in real SSR applications.
- Automated Playwright browser accessibility & visual regression suites for interactive overlays in CI.
