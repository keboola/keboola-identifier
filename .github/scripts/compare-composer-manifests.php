<?php

declare(strict_types=1);

// The root manifest installs the package from a tag; php/composer.json is the development
// manifest. A consumer must get the same package from both, so these keys have to match.
const SHARED_KEYS = ['name', 'description', 'type', 'license', 'require'];

if ($argc !== 3) {
    fwrite(STDERR, "Usage: php compare-composer-manifests.php <root manifest> <php manifest>\n");
    exit(2);
}

$manifests = [];
foreach ([$argv[1], $argv[2]] as $path) {
    $content = file_get_contents($path);
    if ($content === false) {
        fwrite(STDERR, sprintf("Cannot read %s\n", $path));
        exit(2);
    }
    $manifests[$path] = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
}

[$rootPath, $phpPath] = array_keys($manifests);
$differences = [];
foreach (SHARED_KEYS as $key) {
    if (($manifests[$rootPath][$key] ?? null) !== ($manifests[$phpPath][$key] ?? null)) {
        $differences[] = $key;
    }
}

if ($differences !== []) {
    fwrite(STDERR, sprintf("%s and %s differ in: %s\n", $rootPath, $phpPath, implode(', ', $differences)));
    exit(1);
}

echo sprintf("%s and %s agree on: %s\n", $rootPath, $phpPath, implode(', ', SHARED_KEYS));
