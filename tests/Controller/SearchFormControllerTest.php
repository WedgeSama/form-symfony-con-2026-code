<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SearchFormControllerTest extends WebTestCase
{
    public function testFirstVisitShowsAllProductsAndDoesNotSubmitTheForm(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/search-form');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form[method="get"] input[name="q"]');
        self::assertSelectorNotExists('input[name="_token"]');
        self::assertSelectorExists('form > div.search-form > .form-row input[name="q"]');
        self::assertSelectorTextContains('h2', '5 products');
        self::assertSelectorTextContains('.form-data section:last-child', 'Not submitted yet.');
        self::assertStringStartsWith('Mechanical keyboard (Keychron)', $crawler->filter('.results li')->first()->text());
    }

    public function testSearchByText(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/search-form', ['q' => 'MOUSE']);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', '1 product');
        self::assertCount(1, $crawler->filter('.results li'));
        self::assertSelectorTextContains('.results', 'Wireless mouse');
        self::assertSame('MOUSE', $crawler->filter('input[name="q"]')->attr('value'));
    }

    public function testMaximumPriceAndBrand(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/search-form', ['max_price' => '60', 'brand' => 'logitech']);

        $names = $crawler->filter('.results li')->each(static fn ($li): string => explode(' (', $li->text())[0]);
        self::assertSame(['Wireless mouse', 'Webcam'], $names);
    }

    public function testParametersOfTheUrlThatAreNotInTheFormAreIgnored(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/search-form', ['q' => 'mouse', 'utm_source' => 'newsletter']);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', '1 product');
    }

    public function testSearchByBrandUsesTheValueOfTheEnum(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/search-form');

        self::assertSame(['', 'anker', 'dell', 'keychron', 'logitech'], $crawler->filter('select[name="brand"] option')->each(static fn ($option): string => $option->attr('value')));
        self::assertSame('All brands', $crawler->filter('select[name="brand"] option')->first()->text());

        $crawler = $client->request('GET', '/examples/search-form', ['brand' => 'logitech']);
        self::assertSelectorTextContains('h2', '2 products');
        self::assertSame('logitech', $crawler->filter('select[name="brand"] option[selected]')->attr('value'));
    }

    public function testInvalidCriteriaShowErrorsAndNoResults(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/search-form', ['max_price' => '-5']);

        self::assertSelectorExists('.form-errors');
        self::assertSelectorTextContains('h2', '0 products');
    }

    public function testTheSubmitButtonOfTheFormUsesPlainParameters(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/search-form');
        $client->submitForm('Search', ['q' => 'key', 'brand' => 'keychron'], 'GET');

        self::assertResponseIsSuccessful();
        $query = $client->getRequest()->query->all();
        self::assertSame('key', $query['q']);
        self::assertArrayNotHasKey('product_search', $query);
        self::assertSelectorTextContains('h2', '1 product');
        self::assertSelectorTextContains('.results', 'Mechanical keyboard');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/search-form"]');
    }
}
