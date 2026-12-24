# Upgrading from SERIXA v1.x to v2.0.0

Full upgrade instructions, breaking changes, and new API adoption notes are documented in **[docs/UPGRADE-v2.md](docs/UPGRADE-v2.md)**.

## Quick Checklist

1. Require `"serixa/framework": "^2.0"` (PHP `^8.2`) and run `composer update`.
2. Rebuild compiled assets with `vendor/bin/serixa build`.
3. Replace any inline `on*` HTML attributes (`onclick`, `onload`) with `->onClick('name')` + `window.Serixa.register('name', fn)`.
4. Ensure `Text::as()` uses semantic text/heading tags from the v2 allowlist.
5. Pass `--local` to `serixa new` only when developing inside a monorepo checkout; omit it for Packagist projects.
