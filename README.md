# SERIXA

[![CI](https://github.com/YasasPasinduFernando/serixa/actions/workflows/ci.yml/badge.svg)](https://github.com/YasasPasinduFernando/serixa/actions/workflows/ci.yml)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/releases/8.2/en.php)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Docs](https://img.shields.io/badge/docs-serixa.yasaboy.com-0f172a)](https://serixa.yasaboy.com)

**SERIXA** is a Flutter-inspired PHP UI engine.

Write PHP widgets. SERIXA renders semantic HTML, applies a theme, compiles offline CSS, and ships a tiny progressive-enhancement runtime. It is **not** a JavaScript framework, **not** a Laravel/Symfony alternative, and **not** a template engine.

> Compose a **widget tree** in PHP → walk it through a **render pipeline** → emit clean HTML + compiled CSS.

**Documentation:** [https://serixa.yasaboy.com](https://serixa.yasaboy.com)  
**Source:** [github.com/YasasPasinduFernando/serixa](https://github.com/YasasPasinduFernando/serixa)

---

## Why SERIXA exists

Most PHP UIs either become a tangle of templates or push the entire interface into a SPA. SERIXA keeps the UI in PHP — structured like Flutter widgets — while staying server-rendered and progressive.

You get:

- **Widget Tree** — nest `Column`, `Row`, `Card`, `Button`, … as real PHP objects
- **Semantic HTML renderer** — accessible markup by default
- **Offline CSS compiler** — Theme Compiler → `/assets/serixa.css` (no Tailwind CDN)
- **Design tokens + themes** — swap themes without rewriting widgets
- **Tiny runtime** — optional `serixa.js` for modals, tabs, drawers when you need them

---

## Quick start

```bash
composer require serixa/framework:^2.0
```

```php
<?php

declare(strict_types=1);

use Serixa\Component\Button;
use Serixa\Component\Column;
use Serixa\Component\Text;
use Serixa\Document\Document;
use Serixa\Rendering\Renderer;

require 'vendor/autoload.php';

$document = Document::make()
    ->title('Hello SERIXA')
    ->description('My first widget tree')
    ->body(
        Column::make([
            Text::make('Hello, SERIXA')->as('h1')->size('xl')->weight('bold'),
            Button::make('Continue')->primary(),
        ])->gap(3),
    );

header('Content-Type: text/html; charset=utf-8');
echo (new Renderer())->render($document);
```

Scaffold an app with the CLI (monorepo or after Packagist publish):

```bash
composer require --dev serixa/cli
vendor/bin/serixa new blog
cd blog && composer install
vendor/bin/serixa build
php -S localhost:8000 -t public
```

Official presets: `admin` · `blog` · `ecommerce` · `crm` · `cms` · `saas`

---

## Widget tree & rendering pipeline

```text
PHP widgets (tree)
        │
        ▼
  Document + Assets
        │
        ▼
  Render pipeline (theme · a11y · HTML)
        │
        ▼
  Semantic HTML + serixa.css + optional serixa.js
```

Widgets are PHP objects. The renderer walks the tree, resolves theme classes / tokens, and emits HTML. CSS is compiled **offline** (`serixa build` / Theme Compiler). Interactive widgets register markers that the progressive-enhancement runtime mounts only when present.

---

## Installation

| Path | Guide |
|------|-------|
| Packagist / Composer | `composer require serixa/framework:^2.0` — [docs/installation.md](docs/installation.md) |
| Getting started | [docs/getting-started.md](docs/getting-started.md) |
| Upgrade v1.x -> v2.0.0 | [UPGRADE-2.0.md](UPGRADE-2.0.md) · [docs/UPGRADE-v2.md](docs/UPGRADE-v2.md) |
| First blog tutorial | [docs/first-blog.md](docs/first-blog.md) |
| First dashboard | [docs/first-dashboard.md](docs/first-dashboard.md) |

**Requirements:** PHP **8.2+**, Composer 2.

Pass `--local` when scaffolding inside a monorepo checkout (`vendor/bin/serixa new my-app --local`) to link via Composer `path` repository instead of Packagist.

---

## Package ecosystem

This repository ships **`serixa/framework` (v2.0.0)** plus approved open-source companion packages under [`packages/`](packages/).

### Core

| Package | Role |
|---------|------|
| [`serixa/framework`](framework/) | Widget engine, `Grid`, `Document`, `Renderer`, `CustomTheme`, `StyleCompiler`, `serixa.js` v2.0.0 |

### UI kits

| Package | Role |
|---------|------|
| [`serixa/icons`](packages/icons/) | Inline SVG icon widgets (`heroicons`, `feather`, `lucide`) |
| [`serixa/forms`](packages/forms/) | FormBuilder, FormBinder, RequestData, CSRF & Validator |
| [`serixa/admin`](packages/admin/) | Admin `AppShell`, `Sidebar`, `TopBar`, `MetricCard`, `Page` |
| [`serixa/charts`](packages/charts/) | SSR SVG charts with accessible table fallbacks |
| [`serixa/calendar`](packages/calendar/) | Month, week, day, timeline & mini-calendar widgets |
| [`serixa/auth-ui`](packages/auth-ui/) | Login, register & profile UI surfaces (HTML only) |

### Developer tools

| Package | Role |
|---------|------|
| [`serixa/cli`](packages/cli/) | `serixa` v2.0.0 (`new`, `make:*`, `build`, `docs`, `doctor`, `profile`) |
| [`serixa/devtools`](packages/devtools/) | Dev-only tree inspectors & overlays |

---

## Starter kits

| Starter | Status |
|---------|--------|
| [`starters/blog`](starters/blog/) | Full kit |
| [`starters/admin`](starters/admin/) | Full kit |
| [`starters/crm`](starters/crm/) | Full kit |

---

## Architecture

Public repository layout:

```text
SERIXA/
  framework/     # serixa/framework (v2.0.0 package)
  packages/      # Approved first-party packages
  starters/      # Full starter kits (admin, blog, crm)
  website/       # Documentation site (SERIXA SSR app)
  docs/          # Public Markdown documentation source
  tools/         # Scripts & release safety tooling
```

Deeper reading: [docs/architecture.md](docs/architecture.md) · [docs/widget-tree.md](docs/widget-tree.md) · [docs/themes.md](docs/themes.md) · [RELEASE_PROCESS.md](RELEASE_PROCESS.md)

---

## Documentation

| Topic | Link |
|-------|------|
| Live docs site | [https://serixa.yasaboy.com](https://serixa.yasaboy.com) |
| Release notes v2.0.0 | [docs/RELEASE-NOTES-v2.md](docs/RELEASE-NOTES-v2.md) |
| Upgrade guide v2.0 | [docs/UPGRADE-v2.md](docs/UPGRADE-v2.md) |
| Installation | [docs/installation.md](docs/installation.md) |
| Getting started | [docs/getting-started.md](docs/getting-started.md) |
| Styling / Theme Compiler | [docs/styling.md](docs/styling.md) |
| Themes & Dark Mode | [docs/themes.md](docs/themes.md) |
| CLI v2.0.0 | [docs/cli.md](docs/cli.md) |
| FAQ | [docs/faq.md](docs/faq.md) |
| Roadmap | [docs/roadmap.md](docs/roadmap.md) |

---

## Roadmap

- **Current stable release:** **v2.0.0** (Security hardening, dark mode fixes, `Grid`, `CustomTheme`, Packagist `^2.0`).
- **Details:** [docs/roadmap.md](docs/roadmap.md) · [CHANGELOG.md](CHANGELOG.md)

---

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) and [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md).

- Issues: [GitHub Issues](https://github.com/YasasPasinduFernando/serixa/issues)  
- Security: [SECURITY.md](SECURITY.md) — **do not** file public issues for vulnerabilities  
- Conduct: [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md) 

---

## License

MIT — see [LICENSE](LICENSE).
