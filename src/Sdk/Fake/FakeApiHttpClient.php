<?php

namespace App\Sdk\Fake;

use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;
use Symfony\Contracts\Service\ResetInterface;

final class FakeApiHttpClient implements HttpClientInterface, ResetInterface
{
    private const DATA = [
        '/products' => [
            ['id' => 1, 'name' => 'Mechanical keyboard', 'brand' => 'keychron', 'price' => 89.9],
            ['id' => 2, 'name' => 'Wireless mouse', 'brand' => 'logitech', 'price' => 29.5],
            ['id' => 3, 'name' => 'USB-C hub', 'brand' => 'anker', 'price' => 45.0],
            ['id' => 4, 'name' => '27 inch monitor', 'brand' => 'dell', 'price' => 259.0],
            ['id' => 5, 'name' => 'Webcam', 'brand' => 'logitech', 'price' => 59.9],
        ],
        '/suppliers' => [
            ['id' => 1, 'name' => 'Northwind', 'country' => 'US'],
            ['id' => 2, 'name' => 'Acme Europe', 'country' => 'FR'],
            ['id' => 3, 'name' => 'Globex', 'country' => 'DE'],
            ['id' => 4, 'name' => 'Initech', 'country' => 'JP'],
        ],
    ];

    private readonly MockHttpClient $client;

    /** @var list<string> */
    private array $requests = [];

    public function __construct()
    {
        $this->client = new MockHttpClient($this->respond(...), 'https://api.example.test');
    }

    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        return $this->client->request($method, $url, $options);
    }

    public function stream(ResponseInterface|iterable $responses, ?float $timeout = null): ResponseStreamInterface
    {
        return $this->client->stream($responses, $timeout);
    }

    public function withOptions(array $options): static
    {
        return $this;
    }

    /**
     * @return list<string> The requests received since the start of the request or the last reset, like "GET /products?ids=2"
     */
    public function getRequests(): array
    {
        return $this->requests;
    }

    public function reset(): void
    {
        $this->requests = [];
    }

    private function respond(string $method, string $url): ResponseInterface
    {
        $parts = parse_url($url);
        $path = $parts['path'] ?? '/';
        parse_str($parts['query'] ?? '', $query);
        $ids = isset($query['ids']) && '' !== $query['ids'] ? explode(',', (string) $query['ids']) : null;

        $this->requests[] = $method.' '.$path.(null !== $ids ? '?ids='.implode(',', $ids) : '');

        $rows = self::DATA[$path] ?? null;
        if (null === $rows) {
            return new MockResponse('{"error":"Not found"}', ['http_code' => 404, 'response_headers' => ['content-type: application/json']]);
        }

        if (null !== $ids) {
            $rows = array_values(array_filter($rows, static fn (array $row): bool => \in_array((string) $row['id'], $ids, true)));
        }

        return new MockResponse(json_encode($rows, \JSON_THROW_ON_ERROR), ['response_headers' => ['content-type: application/json']]);
    }
}
