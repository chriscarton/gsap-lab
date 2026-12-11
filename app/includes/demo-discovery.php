<?php

function demoPackages(string $demosRoot): array
{
    $packages = [];

    if (!is_dir($demosRoot)) {
        return $packages;
    }

    foreach (glob($demosRoot . '/*', GLOB_ONLYDIR) ?: [] as $categoryDir) {
        foreach (glob($categoryDir . '/*', GLOB_ONLYDIR) ?: [] as $demoDir) {
            if (!is_file($demoDir . '/index.html')) {
                continue;
            }

            $packages[] = basename($categoryDir) . '/' . basename($demoDir);
        }
    }

    sort($packages);
    return $packages;
}

function demoDisplayName(string $demoName): string
{
    $name = basename($demoName);
    $name = str_replace(['-', '_'], ' ', $name);
    $name = ucwords($name);

    return $name === 'To' ? 'gsap.to()' : $name;
}
