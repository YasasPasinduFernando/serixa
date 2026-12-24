#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Verify package skeletons exist and composer.json is valid.
 *
 * Core public packages are always required; additional experimental or
 * domain packages present in the private development workspace are also checked.
 */
$root = dirname(__DIR__, 2);
$required = [
    'icons', 'charts', 'calendar', 'admin', 'auth-ui', 'devtools', 'cli', 'forms',
];
$failed = 0;

foreach ($required as $name) {
    if (! is_file($root . '/packages/' . $name . '/composer.json')) {
        fwrite(STDERR, "Missing required package composer.json for serixa/{$name}\n");
        $failed++;
    }
}

$dirs = glob($root . '/packages/*', GLOB_ONLYDIR) ?: [];
sort($dirs);

foreach ($dirs as $dir) {
    $name = basename($dir);
    $composer = $dir . '/composer.json';
    if (! is_file($composer)) {
        fwrite(STDERR, "Missing composer.json for serixa/{$name}\n");
        $failed++;
        continue;
    }
    $json = json_decode((string) file_get_contents($composer), true);
    if (! is_array($json) || ($json['name'] ?? '') !== 'serixa/' . $name) {
        fwrite(STDERR, "Invalid package name in packages/{$name}\n");
        $failed++;
        continue;
    }
    fwrite(STDOUT, "OK serixa/{$name}\n");
}

exit($failed > 0 ? 1 : 0);
