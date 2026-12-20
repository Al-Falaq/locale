<?php

declare(strict_types=1);

$manifest = json_decode((string) file_get_contents($argv[1] ?? 'release-manifest.json'), true, 512, JSON_THROW_ON_ERROR);

foreach (['dataset_id', 'revision', 'source', 'license', 'effective_date', 'span', 'generator', 'digest', 'values', 'attestation'] as $field) {
    if (! array_key_exists($field, $manifest)) {
        fwrite(STDERR, sprintf("Missing manifest field: %s\n", $field));
        exit(1);
    }
}

$actual = hash('sha256', implode("\n", $manifest['values']));

if (! hash_equals((string) $manifest['digest'], $actual)) {
    fwrite(STDERR, sprintf("manifest digest mismatch: expected %s, computed %s\n", $manifest['digest'], $actual));
    exit(1);
}

echo "manifest OK\n";
