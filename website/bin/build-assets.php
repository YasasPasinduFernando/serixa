<?php

declare(strict_types=1);

/**
 * Offline asset & search-index build for the documentation website.
 *
 *     php bin/build-assets.php
 */

use App\DocsCatalog;
use Serixa\Runtime\ClientRuntime;
use Serixa\Styling\StyleSheet;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);

try {
    $css = StyleSheet::build($root);
} catch (Throwable $e) {
    fwrite(STDERR, 'CSS build failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$runtimeSrc = ClientRuntime::scriptPath();
$runtimeDest = $root . '/public/assets/runtime/serixa.js';
if (! is_dir(dirname($runtimeDest))) {
    mkdir(dirname($runtimeDest), 0775, true);
}
copy($runtimeSrc, $runtimeDest);

$searchEntries = [];
foreach (DocsCatalog::all() as $entry) {
    $path = DocsCatalog::resolvePath($entry['source']);
    $raw = is_file($path) ? (string) file_get_contents($path) : '';
    $plain = trim((string) preg_replace('/\s+/', ' ', strip_tags($raw)));
    $plain = str_replace(['`', '#', '*', '|'], '', $plain);
    $plain = trim((string) preg_replace('/\s+/', ' ', $plain));

    $searchEntries[] = [
        'slug' => $entry['slug'],
        'title' => $entry['title'],
        'group' => $entry['group'],
        'url' => '/' . rawurlencode(DocsCatalog::route($entry['slug'])) . '/',
        'snippet' => mb_substr($plain, 0, 140),
        'text' => mb_substr($plain, 0, 1800),
    ];
}

file_put_contents(
    $root . '/public/assets/search-index.json',
    json_encode($searchEntries, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
);

echo sprintf(
    "Built %s (%d bytes, %d rules) from [%s]%s",
    'public/assets/serixa.css',
    $css['bytes'],
    $css['rules'] ?? 0,
    implode(', ', $css['sources']),
    PHP_EOL,
);
echo "Copied runtime -> public/assets/runtime/serixa.js" . PHP_EOL;
echo sprintf("Generated search index -> public/assets/search-index.json (%d docs)%s", count($searchEntries), PHP_EOL);
