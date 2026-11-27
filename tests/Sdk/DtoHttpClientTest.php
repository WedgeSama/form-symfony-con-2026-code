<?php

namespace App\Tests\Sdk;

use App\Sdk\Dto\Brand;
use App\Sdk\Dto\Product;
use App\Sdk\Dto\Supplier;
use App\Sdk\Fake\FakeApiHttpClient;
use App\Sdk\ProductHttpClient;
use App\Sdk\SupplierHttpClient;
use PHPUnit\Framework\TestCase;

final class DtoHttpClientTest extends TestCase
{
    public function testAllHydratesTheDtos(): void
    {
        $products = (new ProductHttpClient(new FakeApiHttpClient()))->all();

        self::assertCount(5, $products);
        self::assertContainsOnlyInstancesOf(Product::class, $products);
        self::assertSame('Mechanical keyboard', $products[0]->name);
        self::assertSame(Brand::Keychron, $products[0]->brand);
        self::assertSame(89.9, $products[0]->price);
    }

    public function testByIdsReturnsTheExistingDtos(): void
    {
        $api = new FakeApiHttpClient();
        $suppliers = (new SupplierHttpClient($api))->byIds(['2', '4', '99']);

        self::assertContainsOnlyInstancesOf(Supplier::class, $suppliers);
        self::assertSame([2, 4], array_map(static fn (Supplier $supplier): int => $supplier->id, $suppliers));
        self::assertSame(['GET /suppliers?ids=2,4,99'], $api->getRequests());
    }

    public function testByIdsWithoutIdsMakesNoCall(): void
    {
        $api = new FakeApiHttpClient();

        self::assertSame([], (new ProductHttpClient($api))->byIds([]));
        self::assertSame([], $api->getRequests());
    }

    public function testRequestsAreRecordedAndReset(): void
    {
        $api = new FakeApiHttpClient();
        (new ProductHttpClient($api))->all();

        self::assertSame(['GET /products'], $api->getRequests());

        $api->reset();
        self::assertSame([], $api->getRequests());
    }

    public function testUnknownPathIsNotFound(): void
    {
        $api = new FakeApiHttpClient();

        self::assertSame(404, $api->request('GET', '/unknown')->getStatusCode());
    }
}
