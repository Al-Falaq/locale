<?php

declare(strict_types=1);

// Generate a deterministic CycloneDX 1.5 SBOM from Composer's installed
// metadata. No runtime dependencies are added: this only reads the file that
// `composer install` writes to vendor/composer/installed.json.
$root = dirname(__DIR__);
$installedPath = $root . '/vendor/composer/installed.json';

if (! is_file($installedPath)) {
    fwrite(STDERR, "SBOM source missing: run `composer install` first.\n");
    exit(1);
}

/** @var array{packages?: array<int, array<string, mixed>>, dev-packages?: array<int, array<string, mixed>>} $installed */
$installed = json_decode((string) file_get_contents($installedPath), true, 512, JSON_THROW_ON_ERROR);

/**
 * @param array<string, mixed> $package
 * @return array<string, mixed>
 */
$component = static function (array $package, string $scope): array {
    $name = (string) $package['name'];
    $version = (string) ($package['version'] ?? 'unknown');
    $purl = 'pkg:composer/' . $name . '@' . $version;

    /** @var array<string, mixed> $result */
    $result = [
        'type' => 'library',
        'bom-ref' => $purl,
        'name' => $name,
        'version' => $version,
        'purl' => $purl,
        'scope' => $scope,
    ];

    $licenses = $package['license'] ?? [];
    if (is_string($licenses)) {
        $licenses = [$licenses];
    }
    if (is_array($licenses)) {
        /** @var list<string> $ids */
        $ids = array_values(array_filter($licenses, 'is_string'));
        if ($ids !== []) {
            $result['licenses'] = array_map(
                static fn (string $id): array => ['license' => ['id' => $id]],
                $ids,
            );
        }
    }

    return $result;
};

/** @var list<array<string, mixed>> $components */
$components = [];
foreach ($installed['packages'] ?? [] as $package) {
    $components[] = $component($package, 'required');
}
foreach ($installed['dev-packages'] ?? [] as $package) {
    $components[] = $component($package, 'optional');
}

usort($components, static fn (array $a, array $b): int => strcmp((string) $a['name'], (string) $b['name']));

$rootVersion = getenv('COMPOSER_ROOT_VERSION');
$sbom = [
    'bomFormat' => 'CycloneDX',
    'specVersion' => '1.5',
    'version' => 1,
    'metadata' => [
        'component' => [
            'type' => 'application',
            'name' => 'al-falaq/locale',
            'version' => $rootVersion === false || $rootVersion === '' ? 'dev-main' : $rootVersion,
        ],
        'authors' => [['name' => 'Al-Falaq maintainers']],
    ],
    'components' => $components,
];

$json = json_encode($sbom, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
$out = $argv[1] ?? null;
if ($out !== null) {
    file_put_contents($out, $json);
    fwrite(STDERR, sprintf("SBOM written to %s (%d components)\n", $out, count($components)));
} else {
    echo $json;
}
