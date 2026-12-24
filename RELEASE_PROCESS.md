# SERIXA Release & Repository Separation Process

SERIXA separates **private day-to-day development** from **public open-source releases** so experimental features, internal notes, and private roadmaps never leak into public Git history or Packagist packages.

## Repository Topology

| Repository | Visibility | Role |
|-----------|------------|------|
| `YasasPasinduFernando/serixa-development` | **Private** | Primary development monorepo (`origin`), full commit history, experimental packages, internal notes, AI skills, validation fixtures |
| `YasasPasinduFernando/serixa` | **Public** | Curated open-source framework ecosystem (`public` remote), MIT license, approved packages, starters, docs, website |
| `YasasPasinduFernando/serixa-framework` | **Public** | Composer-compatible `serixa/framework` mirror synced from `framework/` for Packagist distribution |

## End-to-End Release Pipeline

```text
Private Development (serixa-development)
  │
  ├─► 1. Automated QA & Security Review
  │      - Framework PHPUnit + PHPStan + PHP-CS-Fixer (PHP 8.2 & 8.3)
  │      - Packages & Starters QA + composer audit + validate --strict
  │      - Website static export + browser checks
  │
  ├─► 2. Controlled Public Export & Safety Check
  │      - php tools/release/export-public.php --dest=/tmp/serixa-public
  │      - Runs php tools/release/safety-check.php --mode=public
  │      - Blocks private paths, unapproved packages, secrets, local paths
  │      - Commits clean snapshot onto public serixa main (no force-push)
  │
  ├─► 3. Official GitHub Tag & Release
  │      - Create annotated tag vX.Y.Z on YasasPasinduFernando/serixa
  │      - Publish GitHub Release with changelog and upgrade instructions
  │
  ├─► 4. Framework Mirror & Packagist Publication
  │      - .github/workflows/sync-framework.yml mirrors framework/ → serixa-framework
  │      - Tag vX.Y.Z on YasasPasinduFernando/serixa-framework & publish Release
  │      - Verify Packagist updates and test `composer require serixa/framework` in a clean temp project
  │
  └─► 5. Documentation Website Deployment
         - cd website && composer build && php bin/export-static.php
         - Deploy website/dist to Cloudflare Pages project `serixa`
         - Verify https://serixa.yasaboy.com across desktop, tablet, mobile, light & dark modes
```

## Mandatory Rules

1. **Never push `serixa-development` branches directly to `serixa` or `serixa-framework`.** Always use `tools/release/export-public.php`.
2. **Never force-push or rewrite public history** on `serixa` or `serixa-framework`.
3. **Never commit credentials, tokens, `.env` files, or private keys** to any repository (private or public). Use GitHub Actions secrets and Cloudflare Wrangler profiles / secret stores.
4. **Always run `php tools/release/safety-check.php`** before pushing public release snapshots.
