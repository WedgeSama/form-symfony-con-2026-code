<?php

namespace App\Sdk;

interface DtoHttpClientInterface
{
    /**
     * @return list<T>
     */
    public function all(): array;

    /**
     * @param list<string> $ids
     *
     * @return list<T> Only the DTOs that exist
     */
    public function byIds(array $ids): array;
}
