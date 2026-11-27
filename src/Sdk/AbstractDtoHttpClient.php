<?php

namespace App\Sdk;

use App\Sdk\Fake\FakeApiHttpClient;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

abstract class AbstractDtoHttpClient implements DtoHttpClientInterface
{
    public function __construct(
        #[Autowire(service: FakeApiHttpClient::class)]
        private readonly HttpClientInterface $httpClient,
    ) {
    }

    public function all(): array
    {
        return array_map($this->hydrate(...), $this->httpClient->request('GET', $this->path())->toArray());
    }

    public function byIds(array $ids): array
    {
        if ([] === $ids) {
            return [];
        }

        $response = $this->httpClient->request('GET', $this->path(), ['query' => ['ids' => implode(',', $ids)]]);

        return array_map($this->hydrate(...), $response->toArray());
    }

    abstract protected function path(): string;

    /**
     * @param array<string, mixed> $data
     *
     * @return T
     */
    abstract protected function hydrate(array $data): object;
}
