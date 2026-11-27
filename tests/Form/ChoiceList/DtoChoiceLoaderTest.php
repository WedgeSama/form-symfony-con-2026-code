<?php

namespace App\Tests\Form\ChoiceList;

use App\Form\ChoiceList\DtoChoiceLoader;
use App\Sdk\Dto\Brand;
use App\Sdk\Dto\Product;
use App\Sdk\Fake\FakeApiHttpClient;
use App\Sdk\ProductHttpClient;
use PHPUnit\Framework\TestCase;

final class DtoChoiceLoaderTest extends TestCase
{
    private FakeApiHttpClient $api;
    private DtoChoiceLoader $loader;

    protected function setUp(): void
    {
        $this->api = new FakeApiHttpClient();
        $this->loader = new DtoChoiceLoader(new ProductHttpClient($this->api));
    }

    public function testChoiceListIsLoadedOnce(): void
    {
        $this->loader->loadChoiceList();
        $this->loader->loadChoiceList();

        self::assertSame(['GET /products'], $this->api->getRequests());
    }

    public function testChoicesForValuesLoadOnlyTheSubmittedIds(): void
    {
        $choices = $this->loader->loadChoicesForValues(['3', '1'], $this->value(...));

        self::assertSame([3, 1], array_map(static fn (Product $product): int => $product->id, $choices));
        self::assertSame(['GET /products?ids=3,1'], $this->api->getRequests());
    }

    public function testChoicesForValuesKeepTheKeysAndSkipUnknownIds(): void
    {
        $choices = $this->loader->loadChoicesForValues(['a' => '2', 'b' => '99', 'c' => '4'], $this->value(...));

        self::assertSame(['a', 'c'], array_keys($choices));
        self::assertSame(2, $choices['a']->id);
        self::assertSame(4, $choices['c']->id);
    }

    public function testTheLoaderDoesNotKeepTheDtos(): void
    {
        $this->loader->loadChoicesForValues(['1'], $this->value(...));
        $this->loader->loadChoicesForValues(['1'], $this->value(...));

        self::assertSame(['GET /products?ids=1', 'GET /products?ids=1'], $this->api->getRequests());
    }

    public function testNoValuesMakeNoCall(): void
    {
        self::assertSame([], $this->loader->loadChoicesForValues([], $this->value(...)));
        self::assertSame([], $this->api->getRequests());
    }

    public function testValuesForChoicesUseTheCallbackWithoutLoading(): void
    {
        $values = $this->loader->loadValuesForChoices([new Product(7, 'Seven', Brand::Dell, 1.0)], $this->value(...));

        self::assertSame(['7'], $values);
        self::assertSame([], $this->api->getRequests());
    }

    private function value(?Product $product): string
    {
        return (string) $product?->id;
    }
}
