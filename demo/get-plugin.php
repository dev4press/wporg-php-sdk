<?php

declare(strict_types=1);

use Dev4Press\WordPress\SDK\ApiException;
use Dev4Press\WordPress\SDK\Client;

require dirname(__DIR__) . '/vendor/autoload.php';

$client = new Client();

try {
    $archivespress = $client->getPlugin('archivespress');
    printf("%s (%s), version %s\n", $archivespress['name'], $archivespress['slug'], $archivespress['version']);

    $woocommerce = $client->getPlugin('woocommerce', ['fields' => ['sections' => false]]);
    printf("\n%s download\n%s\n", $woocommerce['name'], $woocommerce['download_link']);

    $classicEditor = $client->getPlugin('classic-editor', ['fields' => ['versions' => true]]);
    printf("\n%s recent version entries\n", $classicEditor['name']);
    $versions = $classicEditor['versions'] ?? [];
    unset($versions['trunk']);
    $versionNumbers = array_keys($versions);
    usort($versionNumbers, static fn($left, $right): int => version_compare((string) $right, (string) $left));
    echo implode(', ', array_slice($versionNumbers, 0, 5)), PHP_EOL;
} catch (ApiException $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
