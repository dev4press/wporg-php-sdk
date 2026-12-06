<?php

declare(strict_types=1);

use Dev4Press\WordPress\SDK\ApiException;
use Dev4Press\WordPress\SDK\Client;

require dirname(__DIR__) . '/vendor/autoload.php';

$client = new Client();
$examples = [
    'Search for portfolio themes' => ['search' => 'portfolio', 'per_page' => 3],
    'Browse popular themes' => ['browse' => 'popular', 'per_page' => 3],
    'Browse the second page of block themes' => ['tag' => ['full-site-editing'], 'page' => 2, 'per_page' => 3],
];

try {
    foreach ($examples as $title => $options) {
        $result = $client->queryThemes($options);
        printf("\n%s (page %d of %d)\n", $title, $result['info']['page'], $result['info']['pages']);

        foreach ($result['themes'] as $theme) {
            printf("- %s (%s)\n", $theme['name'], $theme['slug']);
        }
    }
} catch (ApiException $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
