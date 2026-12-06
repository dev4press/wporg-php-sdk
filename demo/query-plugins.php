<?php

declare(strict_types=1);

use Dev4Press\WordPress\SDK\ApiException;
use Dev4Press\WordPress\SDK\Client;

require dirname(__DIR__) . '/vendor/autoload.php';

$client = new Client();
$examples = [
    'Search for contact form plugins' => ['search' => 'contact form', 'per_page' => 3],
    'Browse popular plugins' => ['browse' => 'popular', 'per_page' => 3],
    'Browse the second page of backup plugins' => ['tag' => 'backup', 'page' => 2, 'per_page' => 3],
];

try {
    foreach ($examples as $title => $options) {
        $result = $client->queryPlugins($options);
        printf("\n%s (page %d of %d)\n", $title, $result['info']['page'], $result['info']['pages']);

        foreach ($result['plugins'] as $plugin) {
            printf("- %s (%s)\n", $plugin['name'], $plugin['slug']);
        }
    }
} catch (ApiException $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
