<?php

declare(strict_types=1);

namespace OCWM\Util;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

final class HttpClient
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 10,
            'http_errors' => false
        ]);
    }

    public function get(string $url, array $headers = []): ?array
    {
        try {
            $r = $this->client->get($url, ['headers' => $headers]);
            return [
                'status' => $r->getStatusCode(),
                'body' => (string)$r->getBody()
            ];
        } catch (GuzzleException) {
            return null;
        }
    }

    public function post(string $url, array $json = null, array $headers = []): ?array
    {
        $opts = ['headers' => $headers];
        if ($json !== null) {
            $opts['json'] = $json;
        }
        try {
            $r = $this->client->post($url, $opts);
            return [
                'status' => $r->getStatusCode(),
                'body' => (string)$r->getBody()
            ];
        } catch (GuzzleException) {
            return null;
        }
    }
}
