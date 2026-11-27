<?php

namespace App\Sdk;

use App\Sdk\Dto\Supplier;

#[AsDtoClient(Supplier::class)]
final class SupplierHttpClient extends AbstractDtoHttpClient
{
    protected function path(): string
    {
        return '/suppliers';
    }

    protected function hydrate(array $data): Supplier
    {
        return new Supplier($data['id'], $data['name'], $data['country']);
    }
}
