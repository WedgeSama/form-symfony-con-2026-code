<?php

namespace App\Sdk;

use App\Sdk\Dto\Brand;
use App\Sdk\Dto\Product;

#[AsDtoClient(Product::class)]
final class ProductHttpClient extends AbstractDtoHttpClient
{
    protected function path(): string
    {
        return '/products';
    }

    protected function hydrate(array $data): Product
    {
        return new Product($data['id'], $data['name'], Brand::from($data['brand']), $data['price']);
    }
}
