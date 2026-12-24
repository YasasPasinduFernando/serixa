#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Automated release safety check.
 *
 * Verifies a candidate public repository tree contains:
 *   1. No private/internal/experimental files or unapproved packages/starters.
 *   2. No secrets, tokens, private keys, or environment files.
 *   3. No machine-specific local filesystem paths.
 *
 * Usage:
 *   php tools/release/safety-check.php [--target=/path/to/export] [--mode=public|private]
 */

$target = dirname(__DIR__, 2);
$mode = 'public';

foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--target=')) {
        $target = rtrim(substr($arg, 9), '/\\');
    } elseif (str_starts_with($arg, '--mode=')) {
        $mode = substr($arg, 7);
    }
}

if (! is_dir($target)) {
    fwrite(STDERR, "Safety check target directory does not exist: {$target}\n");
    exit(1);
}

$manifest = require __DIR__ . '/public-manifest.php';
$errors = [];

if ($mode === 'public') {
    foreach ($manifest['forbidden_public_paths'] as $rel) {
        $full = $target . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        if (file_exists($full) || is_link($full)) {
            $errors[] = "Forbidden private/internal path present in public tree: {$rel}";
        }
    }

    $pkgDirs = glob($target . '/packages/*', GLOB_ONLYDIR) ?: [];
    foreach ($pkgDirs as $pkgDir) {
        $name = basename($pkgDir);
        if (! in_array($name, $manifest['approved_packages'], true)) {
            $errors[] = "Unapproved/experimental package present in public tree: packages/{$name}";
        }
    }

    $starterDirs = glob($target . '/starters/*', GLOB_ONLYDIR) ?: [];
    foreach ($starterDirs as $starterDir) {
        $name = basename($starterDir);
        if (! in_array($name, $manifest['approved_starters'], true)) {
            $errors[] = "Unapproved/scaffold starter present in public tree: starters/{$name}";
        }
    }
}

$secretPatterns = [
    'GitHub OAuth/PAT token' => '/\b(?:gh[pousr]_[A-Za-z0-9_]{20,}|github_pat_[A-Za-z0-9_]{20,})\b/',
    'Google API key' => '/\bAIza[0-9A-Za-z\-_]{30,}\b/',
    'OpenAI/Stripe secret key' => '/\b(?:sk|rk)_(?:live|test)_[0-9A-Za-z]{16,}\b|\bsk-[A-Za-z0-9]{24,}\b/',
    'Cloudflare OAuth token' => '/\bcf(?:oat|ort)_[A-Za-z0-9._-]{20,}\b/',
    'AWS access key' => '/\bAKIA[0-9A-Z]{16}\b/',
    'Private key block' => '/-----BEGIN [A-Z ]*PRIVATE KEY-----/',
];

$privatePathPatterns = [
    'Local user filesystem path' => '#/home/yasas/|/media/yasas/|HomeCloud-Transfer|New Volume2#i',
];

$skipDirNames = ['.git', 'vendor', 'node_modules', '.phpunit.cache', '.wrangler'];
$skipExtensions = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'ico', 'woff', 'woff2', 'ttf', 'zip', 'tar', 'gz', 'phar'];

$it = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($target, FilesystemIterator::SKIP_DOTS),
        static function (SplFileInfo $current) use ($skipDirNames): bool {
            if ($current->isDir() && in_array($current->getFilename(), $skipDirNames, true)) {
                return false;
            }

            return true;
        },
    ),
);

$scanned = 0;

/** @var SplFileInfo $file */
foreach ($it as $file) {
    if (! $file->isFile()) {
        continue;
    }

    $full = $file->getPathname();
    $rel = str_replace('\\', '/', ltrim(substr($full, strlen($target)), '/\\'));
    $base = $file->getFilename();

    if ($base === '.env' || (str_starts_with($base, '.env.') && $base !== '.env.example')) {
        $errors[] = "Environment secret file present: {$rel}";
        continue;
    }

    if (preg_match('/\.(pem|key|p12|pfx)$/i', $base) === 1) {
        $errors[] = "Cryptographic key/certificate file present: {$rel}";
        continue;
    }

    $ext = strtolower(pathinfo($base, PATHINFO_EXTENSION));
    if (in_array($ext, $skipExtensions, true)) {
        continue;
    }

    $content = @file_get_contents($full);
    if (! is_string($content) || $content === '') {
        continue;
    }

    ++$scanned;

    foreach ($secretPatterns as $label => $pattern) {
        if (preg_match($pattern, $content) === 1) {
            $errors[] = "{$label} detected in {$rel}";
        }
    }

    if ($mode === 'public' && ! str_starts_with($rel, 'tools/release/')) {
        foreach ($privatePathPatterns as $label => $pattern) {
            if (preg_match($pattern, $content) === 1) {
                $errors[] = "{$label} detected in public file {$rel}";
            }
        }
    }
}

if ($errors !== []) {
    fwrite(STDERR, "RELEASE SAFETY CHECK FAILED (" . count($errors) . " issue(s)):\n");
    foreach ($errors as $error) {
        fwrite(STDERR, "  - {$error}\n");
    }
    exit(1);
}

fwrite(STDOUT, sprintf("Release safety check PASSED (%s mode, %d files scanned, 0 issues).\n", $mode, $scanned));
exit(0);
