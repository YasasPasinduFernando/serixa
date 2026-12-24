#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Controlled clean export from private development repo to public staging directory.
 *
 * Copies ONLY approved public files/directories listed in public-manifest.php,
 * preserves the destination repository's .git history (no force-push, no private
 * history leakage), and executes tools/release/safety-check.php on the result.
 *
 * Usage:
 *   php tools/release/export-public.php --dest=/path/to/public-clone
 */

$dest = null;
foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--dest=')) {
        $dest = rtrim(substr($arg, 7), '/\\');
    }
}

if ($dest === null || $dest === '') {
    fwrite(STDERR, "Usage: php tools/release/export-public.php --dest=/path/to/public-clone\n");
    exit(1);
}

$sourceRoot = dirname(__DIR__, 2);
$manifest = require __DIR__ . '/public-manifest.php';

if (! is_dir($dest)) {
    mkdir($dest, 0775, true);
}

$excludedExact = array_map(
    static fn (string $p): string => trim(str_replace('\\', '/', $p), '/'),
    $manifest['excluded_subpaths'],
);

/**
 * Remove all tracked/working files in $dest except .git/.
 */
$cleanDest = static function (string $dir) use (&$cleanDest): void {
    $items = scandir($dir);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..' || $item === '.git') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_link($path) || is_file($path)) {
            unlink($path);
        } elseif (is_dir($path)) {
            $cleanDest($path);
            @rmdir($path);
        }
    }
};

$excludedDirSegments = ['.git', 'vendor', 'node_modules', '.phpunit.cache', '.wrangler'];

$isExcluded = static function (string $rel) use ($excludedExact, $excludedDirSegments): bool {
    $rel = trim(str_replace('\\', '/', $rel), '/');
    foreach ($excludedExact as $ex) {
        if ($rel === $ex || str_starts_with($rel, $ex . '/')) {
            return true;
        }
    }

    foreach (explode('/', $rel) as $segment) {
        if (in_array($segment, $excludedDirSegments, true)) {
            return true;
        }
    }

    $base = basename($rel);
    if ($base === 'composer.lock' && $rel !== 'framework/composer.lock') {
        return true;
    }
    if ($base === '.env' || (str_starts_with($base, '.env.') && $base !== '.env.example')) {
        return true;
    }

    return str_ends_with($base, '.cache');
};

$copyTree = static function (string $src, string $dst, string $relBase) use (&$copyTree, $isExcluded): int {
    if ($isExcluded($relBase)) {
        return 0;
    }

    if (is_file($src)) {
        $dir = dirname($dst);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        copy($src, $dst);
        chmod($dst, fileperms($src) & 0777);

        return 1;
    }

    if (! is_dir($src)) {
        return 0;
    }

    if (! is_dir($dst)) {
        mkdir($dst, 0775, true);
    }

    $count = 0;
    $items = scandir($src);
    if ($items === false) {
        return 0;
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $rel = $relBase === '' ? $item : $relBase . '/' . $item;
        $count += $copyTree(
            $src . DIRECTORY_SEPARATOR . $item,
            $dst . DIRECTORY_SEPARATOR . $item,
            $rel,
        );
    }

    return $count;
};

$cleanDest($dest);
$copied = 0;

foreach ($manifest['public_root_files'] as $file) {
    $src = $sourceRoot . DIRECTORY_SEPARATOR . $file;
    if (is_file($src)) {
        $copied += $copyTree($src, $dest . DIRECTORY_SEPARATOR . $file, $file);
    }
}

foreach ($manifest['public_dirs'] as $dir) {
    $src = $sourceRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $dir);
    $dst = $dest . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $dir);
    if (is_dir($src)) {
        $copied += $copyTree($src, $dst, $dir);
    }
}

fwrite(STDOUT, sprintf("Exported %d public files to %s\n", $copied, $dest));

$cmd = sprintf(
    '%s %s --target=%s --mode=public',
    escapeshellarg(PHP_BINARY),
    escapeshellarg(__DIR__ . '/safety-check.php'),
    escapeshellarg($dest),
);
passthru($cmd, $code);

exit($code);
