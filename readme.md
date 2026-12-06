# WordPress.org PHP SDK

Search and browse the WordPress.org plugin and theme directories and look up entries by slug. The SDK uses Guzzle and runs in standalone PHP 7.4 or later.

## WordPress.org API endpoints

The SDK sends HTTPS `GET` requests to the official version `1.2` directory endpoints and decodes their JSON responses into PHP associative arrays. The `action` query parameter selects the operation, and `request[...]` carries options such as `slug`, `search`, and `page`.

| Endpoint | WordPress.org action | SDK method |
| --- | --- | --- |
| `https://api.wordpress.org/plugins/info/1.2/` | `query_plugins` | `queryPlugins()` |
| `https://api.wordpress.org/plugins/info/1.2/` | `plugin_information` | `getPlugin()` |
| `https://api.wordpress.org/themes/info/1.2/` | `query_themes` | `queryThemes()` |
| `https://api.wordpress.org/themes/info/1.2/` | `theme_information` | `getTheme()` |

- **Plugins** — [WordPress Codex](https://codex.wordpress.org/WordPress.org_API#Plugins), [server source](https://meta.trac.wordpress.org/browser/sites/trunk/wordpress.org/public_html/wp-content/plugins/plugin-directory/standalone/class-plugins-info-api-request.php), [live Akismet JSON response](https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&request%5Bslug%5D=akismet)
- **Themes** — [WordPress Codex](https://codex.wordpress.org/WordPress.org_API#Themes), [server source](https://meta.trac.wordpress.org/browser/sites/trunk/wordpress.org/public_html/wp-content/plugins/theme-directory/class-themes-api.php), [live Twenty Twenty-Five JSON response](https://api.wordpress.org/themes/info/1.2/?action=theme_information&request%5Bslug%5D=twentytwentyfive)

## Installation

Run `composer install` from the project directory.

## Usage

```php
<?php

use Dev4Press\WordPress\SDK\ApiException;
use Dev4Press\WordPress\SDK\Client;

require __DIR__ . '/vendor/autoload.php';

$client = new Client();

try {
    $plugins = $client->queryPlugins([
        'search' => 'contact form',
        'page' => 1,
        'per_page' => 5,
    ]);
    $plugin = $client->getPlugin('akismet', ['fields' => ['sections' => false]]);

    $themes = $client->queryThemes(['browse' => 'popular', 'per_page' => 5]);
    $theme = $client->getTheme('twentytwentyfive');

    print_r($plugins['plugins']);
    print_r($themes['themes']);
    echo $plugin['name'], PHP_EOL, $theme['name'], PHP_EOL;
} catch (ApiException $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
```

The query methods return one page per call, with the directory entries under `plugins` or `themes` and pagination under `info`. Pass `page` to retrieve another page. The lookup methods return a single entry as an associative array.

The options arrays accept WordPress.org arguments such as `search`, `browse`, `tag`, `locale`, and `fields` where supported. See the [plugin API reference](https://developer.wordpress.org/reference/functions/plugins_api/) and [theme API reference](https://developer.wordpress.org/reference/functions/themes_api/).

Pass a Guzzle `ClientInterface` instance to `new Client($http)` to use your own HTTP configuration. The default client uses a 15-second request timeout. Transport failures, HTTP errors, and invalid or error responses raise `ApiException`. For HTTP errors, `getCode()` contains the HTTP status.

## Demos

Each CLI demo runs three examples against WordPress.org. After `composer install`, run any of these from the project directory.

```bash
php demo/query-plugins.php
php demo/get-plugin.php
php demo/query-themes.php
php demo/get-theme.php
```
