<?php

declare(strict_types=1);

// Integrity check: the manifest's `values` must be the exact lines of the
// canonical seed-label file, and its digest must be the newline-joined hash
// of those lines. This ties the attestation to the shipped labels, so a
// change to the label source cannot leave a stale manifest looking valid.
$manifest = json_decode((string) file_get_contents($argv[1] ?? 'release-manifest.json'), true, 512, JSON_THROW_ON_ERROR);
$source = $argv[2] ?? dirname(__DIR__) . '/src/Internal/SeedLabels.php';

$lines = file($source, FILE_IGNORE_NEW_LINES);
if ($lines === false) {
    fwrite(STDERR, sprintf("Cannot read canonical label file: %s\n", $source));
    exit(1);
}

if (($manifest['values'] ?? null) !== $lines) {
    fwrite(STDERR, "manifest values do not match the canonical label file lines\n");
    exit(1);
}

$actual = hash('sha256', implode("\n", $lines));
if (! hash_equals((string) ($manifest['digest'] ?? ''), $actual)) {
    fwrite(STDERR, sprintf("manifest digest mismatch: expected %s, computed %s\n", $manifest['digest'] ?? '', $actual));
    exit(1);
}

echo "seed label source OK\n";
