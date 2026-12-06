<?php

declare(strict_types=1);

namespace Dev4Press\WordPress\SDK;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use JsonException;

final class Client
{
    private const API_URL = 'https://api.wordpress.org/';

    private ClientInterface $http;

    public function __construct(?ClientInterface $http = null)
    {
        $this->http = $http ?? new GuzzleClient(['timeout' => 15]);
    }

    /**
     * Query the plugin directory. Results include `plugins` and pagination in `info`.
     *
     * @throws ApiException
     */
    public function queryPlugins(array $request = []): array
    {
        return $this->request('plugins', 'query_plugins', $request + ['per_page' => 24]);
    }

    /**
     * Fetch plugin details by directory slug.
     *
     * @throws ApiException
     */
    public function getPlugin(string $slug, array $request = []): array
    {
        return $this->request('plugins', 'plugin_information', ['slug' => $slug] + $request);
    }

    /**
     * Query the theme directory. Results include `themes` and pagination in `info`.
     *
     * @throws ApiException
     */
    public function queryThemes(array $request = []): array
    {
        return $this->request('themes', 'query_themes', $request + ['per_page' => 24]);
    }

    /**
     * Fetch theme details by directory slug.
     *
     * @throws ApiException
     */
    public function getTheme(string $slug, array $request = []): array
    {
        return $this->request('themes', 'theme_information', ['slug' => $slug] + $request);
    }

    private function request(string $directory, string $action, array $request): array
    {
        $url = self::API_URL . $directory . '/info/1.2/';
        $query = http_build_query([
            'action' => $action,
            'request' => $request,
        ], '', '&', PHP_QUERY_RFC3986);

        try {
            $response = $this->http->request('GET', $url, [
                'query' => $query,
                'headers' => ['Accept' => 'application/json'],
                'http_errors' => false,
            ]);
        } catch (GuzzleException $exception) {
            throw new ApiException('Could not reach the WordPress.org API.', 0, $exception);
        }

        $status = $response->getStatusCode();
        if ($status < 200 || $status >= 300) {
            throw new ApiException("WordPress.org returned HTTP {$status}.", $status);
        }

        try {
            $data = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new ApiException('WordPress.org returned invalid JSON.', 0, $exception);
        }

        if (!is_array($data)) {
            throw new ApiException('WordPress.org returned an unexpected response.');
        }

        if (isset($data['error'])) {
            $message = is_string($data['error']) ? $data['error'] : 'Unknown API error';
            throw new ApiException('WordPress.org API error: ' . $message);
        }

        return $data;
    }
}
