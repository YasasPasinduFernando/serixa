# SERIXA CLI (`serixa/cli` v2.0.0)

The CLI is a **separate Composer package** from the runtime framework.

| Package | Role |
|---------|------|
| `serixa/framework` | Widgets, renderer, theme compiler, document engine, `serixa.js` |
| `serixa/cli` | Project scaffolding, code generators, offline asset build, diagnostics |

```bash
composer require --dev serixa/cli:^2.0
vendor/bin/serixa version
```

From a monorepo clone:

```bash
cd packages/cli
composer install
php bin/serixa version
```

## Scaffolding a Project (`serixa new`)

By default in v2.0.0, `serixa new` generates a portable Packagist `composer.json` targeting `"serixa/framework": "^2.0"`:

```bash
vendor/bin/serixa new my-blog --type=blog
cd my-blog
composer install
vendor/bin/serixa build
php -S localhost:8000 -t public
```

Pass `--local` when developing inside a local monorepo checkout to generate a Composer `path` repository pointing to the local `framework/` directory (`*@dev`).

## Global & Generator Commands

| Command | Purpose |
|---------|---------|
| `serixa version` / `--version` / `-V` | Print CLI `2.0.0` version |
| `serixa help [command]` | Show command help |
| `serixa list` | List all registered commands |
| `serixa new <name> [--type=...] [--local]` | Scaffold `admin`, `blog`, `ecommerce`, `crm`, `cms`, `saas` |
| `serixa make:page Dashboard` | Create `pages/DashboardPage.php` |
| `serixa make:component UserCard` | Create `components/UserCard.php` |
| `serixa make:layout Admin` | Create `layouts/AdminLayout.php` |
| `serixa make:theme Dark` | Create `themes/DarkTheme.php` |
| `serixa make:plugin Charts` | Create `plugins/ChartsPlugin.php` |

## Build & Diagnostic Tooling

| Command | Purpose |
|---------|---------|
| `serixa docs` | Write `docs/generated/*` |
| `serixa build` | Compile offline CSS (`serixa.css`), copy `serixa.js`, emit manifest |
| `serixa dev --once` | Single watch cycle (omit `--once` to poll) |
| `serixa doctor` | Inspect PHP >= 8.2, extensions, `Serixa::VERSION`, and compiled assets |
| `serixa inspect` | Print cwd, stylesheet URL, and resolved theme sample |
| `serixa benchmark` | Benchmark `ThemeCompiler`, `StyleCompiler`, and `Renderer` |
| `serixa profile` | Detailed cold/warm timings for caches and `Document` |
| `serixa cache:clear` | Clear in-process caches |
