<?php

declare(strict_types=1);

namespace OCWM\External\Amazon;

use Exception;

/**
 * PAClient
 *
 * Amazon PA-API v5 HTTP client with AWS4 signing + retry logic.
 *
 * Responsibilities:
 * - Sign requests with AWSv4
 * - Send POST to PA-API endpoint
 * - Decode JSON
 * - Retry on throttling errors
 *
 * NOTE:
 * This client does not decide region; that’s handled by PARegionRouter.
 */
final class PAClient
{
    private string $accessKey;
    private string $secretKey;
    private string $partnerTag;
    private string $partnerType = 'Associates';
    private int $maxRetries = 2;
    private int $retryDelay = 300; // ms

    // optional debug mode (false by default)
    private bool $debug = false;

    public function __construct(string $accessKey, string $secretKey, string $partnerTag)
    {
        $this->accessKey  = $accessKey;
        $this->secretKey  = $secretKey;
        $this->partnerTag = $partnerTag;
    }

    /**
     * Convenience: Look up a single ASIN.
     *
     * @param string $asin
     * @param string $marketplace e.g. "US", "CA", "JP"
     * @return array|null
     */
    public static function lookupByASIN(string $asin, string $marketplace): ?array
    {
        $router = PARegionRouter::resolve($marketplace);
        $client = new self(
            \apply_filters('ocwm_pa_access_key', ''),
            \apply_filters('ocwm_pa_secret_key', ''),
            \apply_filters('ocwm_pa_partner_tag', '')
        );

        $payload = [
            'ItemIds'    => [$asin],
            'Resources'  => [
                'ItemInfo.Title',
                'ItemInfo.ProductInfo',
                'Offers.Listings.Price',
                'Offers.Listings.Availability'
            ]
        ];

        return $client->request(
            $router['host'],
            $router['region'],
            $payload
        );
    }

    /**
     * Execute a PA request against a regional endpoint.
     *
     * @param string $host   e.g. webservices.amazon.com
     * @param string $region e.g. us-east-1
     * @param array  $payload PA-API payload array
     * @return array|null
     */
    public function request(string $host, string $region, array $payload): ?array
    {
        $service  = 'ProductAdvertisingAPI';
        $uri      = '/paapi5/getitems';
        $method   = 'POST';
        $endpoint = "https://{$host}{$uri}";

        $payload['PartnerTag']  = $this->partnerTag;
        $payload['PartnerType'] = $this->partnerType;

        $body = json_encode($payload);
        $headers = $this->buildHeaders($host, $region, $service, $method, $uri, $body);

        $attempts = 0;
        do {
            $response = $this->send($endpoint, $body, $headers);

            // success
            if ($response['status'] === 200) {
                return $response['json'];
            }

            // retry on throttling
            if ($response['status'] === 429 && $attempts < $this->maxRetries) {
                usleep($this->retryDelay * 1000);
                $attempts++;
                continue;
            }

            if ($this->debug) {
                error_log('[OCWM PAClient] Request failed with status ' . $response['status']);
                error_log('[OCWM PAClient] Body: ' . print_r($response['json'], true));
            }

            break;
        } while (true);

        return null;
    }

    private function send(string $url, string $body, array $headers): array
    {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->normalizeHeaders($headers));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $responseBody = curl_exec($ch);
        $status       = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $json = json_decode($responseBody ?? '', true);

        return [
            'status' => $status,
            'json'   => $json
        ];
    }

    private function normalizeHeaders(array $headers): array
    {
        $out = [];
        foreach ($headers as $k => $v) {
            $out[] = $k . ': ' . $v;
        }
        return $out;
    }

    private function buildHeaders(string $host, string $region, string $service, string $method, string $uri, string $body): array
    {
        $t = gmdate('Ymd\THis\Z');
        $d = gmdate('Ymd');
        $algorithm = 'AWS4-HMAC-SHA256';

        $hashedPayload = hash('sha256', $body);
        $canonicalHeaders = "content-encoding:amz-1.0\nhost:{$host}\nx-amz-date:{$t}\n";
        $signedHeaders = 'content-encoding;host;x-amz-date';

        $canonicalRequest = implode("\n", [
            $method,
            $uri,
            '',
            $canonicalHeaders,
            $signedHeaders,
            $hashedPayload
        ]);

        $credentialScope = "{$d}/{$region}/{$service}/aws4_request";
        $stringToSign = implode("\n", [
            $algorithm,
            $t,
            $credentialScope,
            hash('sha256', $canonicalRequest)
        ]);

        $signature = hash_hmac('sha256', $stringToSign, $this->signingKey($d, $region, $service));

        return [
            'content-encoding' => 'amz-1.0',
            'content-type'     => 'application/json; charset=utf-8',
            'host'             => $host,
            'x-amz-date'       => $t,
            'x-amz-target'     => 'com.amazon.paapi5.v1.ProductAdvertisingAPIv1.GetItems',
            'authorization'    => $this->buildAuthHeader($algorithm, $this->accessKey, $credentialScope, $signedHeaders, $signature)
        ];
    }

    private function signingKey(string $date, string $region, string $service): string
    {
        $kDate    = hash_hmac('sha256', $date, 'AWS4' . $this->secretKey, true);
        $kRegion  = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', $service, $kRegion, true);
        return hash_hmac('sha256', 'aws4_request', $kService, true);
    }

    private function buildAuthHeader(string $algorithm, string $accessKey, string $scope, string $signedHeaders, string $signature): string
    {
        return "{$algorithm} Credential={$accessKey}/{$scope}, SignedHeaders={$signedHeaders}, Signature={$signature}";
    }

    public function setRetries(int $times, int $delayMs = 300): void
    {
        $this->maxRetries = $times;
        $this->retryDelay = $delayMs;
    }

    public function enableDebug(bool $enabled = true): void
    {
        $this->debug = $enabled;
    }
}
