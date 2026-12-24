#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Verify starter skeletons exist and are structurally sound.
 */
$root = dirname(__DIR__, 2);
$required = ['blog', 'admin', 'crm'];
$failed = 0;

foreach ($required as $name) {
    if (! is_dir($root . '/starters/' . $name)) {
        fwrite(STDERR, "Missing required starter starters/{$name}\n");
        $failed++;
    }
}

$dirs = glob($root . '/starters/*', GLOB_ONLYDIR) ?: [];
sort($dirs);

foreach ($dirs as $base) {
    $name = basename($base);
    $starterFailed = false;
    foreach (['composer.json', 'README.md', 'public/index.php', 'config/app.php'] as $rel) {
        if (! is_file($base . '/' . $rel)) {
            fwrite(STDERR, "Missing starters/{$name}/{$rel}\n");
            $failed++;
            $starterFailed = true;
        }
    }
    foreach (['app', 'components', 'layouts', 'pages', 'public', 'config'] as $dir) {
        if (! is_dir($base . '/' . $dir)) {
            fwrite(STDERR, "Missing starters/{$name}/{$dir}\n");
            $failed++;
            $starterFailed = true;
        }
    }
    if (! $starterFailed) {
        fwrite(STDOUT, "OK starter {$name}\n");
    }
}

exit($failed > 0 ? 1 : 0);
