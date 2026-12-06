<?php

declare(strict_types=1);

use Dev4Press\WordPress\SDK\ApiException;
use Dev4Press\WordPress\SDK\Client;

require dirname(__DIR__) . '/vendor/autoload.php';

$client = new Client();

try {
    $twentyTwentyFive = $client->getTheme('twentytwentyfive');
    printf("%s (%s), version %s\n", $twentyTwentyFive['name'], $twentyTwentyFive['slug'], $twentyTwentyFive['version']);

    $astra = $client->getTheme('astra', ['fields' => ['downloadlink' => true]]);
    printf("\n%s download\n%s\n", $astra['name'], $astra['download_link']);

    $generatePress = $client->getTheme('generatepress', ['fields' => ['tags' => true]]);
    printf("\n%s directory tags\n", $generatePress['name']);
    echo implode(', ', $generatePress['tags'] ?? []), PHP_EOL;
} catch (ApiException $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
