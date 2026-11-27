<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

final class DependentFormControllerTest extends WebTestCase
{
    public function testThePageStartsWithADisabledProductFieldInATurboFrame(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/dependent-form');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('turbo-frame#product-order form[action="/examples/dependent-form"]');
        self::assertSelectorExists('select[name="product_order[brand]"][onchange="this.form.requestSubmit()"]');
        self::assertSelectorExists('select[name="product_order[product]"][disabled]');
        self::assertSelectorNotExists('[name="product_order[warrantyYears]"]');
        self::assertCount(1, $crawler->filter('select[name="product_order[product]"] option'));
        self::assertSelectorExists('button[name="product_order[save]"][value="save"][data-turbo-frame="_top"]');
    }

    public function testChangingTheBrandShowsItsProductsWithoutErrors(): void
    {
        $client = static::createClient();
        $crawler = $this->autoSubmit($client, ['brand' => 'logitech']);

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('turbo-frame#product-order');
        self::assertSelectorNotExists('select[name="product_order[product]"][disabled]');
        self::assertSame(['', '2', '5'], $crawler->filter('select[name="product_order[product]"] option')->each(static fn ($option): string => $option->attr('value')));
        self::assertSelectorNotExists('.form-errors');
        self::assertSelectorTextContains('.form-data section:last-child', 'Not submitted yet.');
    }

    public function testAnExpensiveProductShowsTheWarranty(): void
    {
        $client = static::createClient();
        $crawler = $this->autoSubmit($client, ['brand' => 'dell', 'product' => '4']);

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('select[name="product_order[warrantyYears]"]');
        self::assertSame(['', '1', '2', '3'], $crawler->filter('select[name="product_order[warrantyYears]"] option')->each(static fn ($option): string => $option->attr('value')));
        self::assertSelectorNotExists('.form-errors');
    }

    public function testACheapProductHasNoWarranty(): void
    {
        $client = static::createClient();
        $this->autoSubmit($client, ['brand' => 'keychron', 'product' => '1']);

        self::assertResponseIsSuccessful();
        self::assertSelectorNotExists('[name="product_order[warrantyYears]"]');
    }

    public function testChangingTheBrandAfterAProductWasChosen(): void
    {
        $client = static::createClient();
        $crawler = $this->autoSubmit($client, ['brand' => 'logitech', 'product' => '4', 'warrantyYears' => '2']);

        self::assertResponseIsSuccessful();
        self::assertSelectorNotExists('.form-errors');
        self::assertSame(['', '2', '5'], $crawler->filter('select[name="product_order[product]"] option')->each(static fn ($option): string => $option->attr('value')));
        self::assertSelectorNotExists('select[name="product_order[product]"] option[selected]:not([value=""])');
        self::assertSelectorNotExists('[name="product_order[warrantyYears]"]');
    }

    public function testSaveWithTheChosenProduct(): void
    {
        $client = static::createClient();
        $this->save($client, ['brand' => 'dell', 'product' => '4', 'warrantyYears' => '2']);

        self::assertResponseRedirects('/examples/dependent-form');

        $client->followRedirect();
        self::assertSelectorTextContains('.form-data section:last-child', 'App\Sdk\Dto\Product');
        self::assertSelectorTextContains('.form-data section:last-child', '27 inch monitor');
        self::assertSelectorTextContains('.form-data section:last-child', 'warrantyYears: 2');
    }

    public function testSaveWithoutProductShowsTheError(): void
    {
        $client = static::createClient();
        $this->save($client, ['brand' => 'dell']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('#product_order_product-container .form-errors', 'Choose a product.');
        self::assertSelectorTextContains('#product_order_product', '27 inch monitor');
    }

    public function testSaveWithoutBrandShowsTheError(): void
    {
        $client = static::createClient();
        $this->save($client, ['brand' => '']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('#product_order_brand-container .form-errors', 'Choose a brand.');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/dependent-form"]');
    }

    /**
     * What Turbo sends when a field changes: the form is submitted by "requestSubmit()", without a button.
     *
     * @param array<string, string> $fields
     */
    private function autoSubmit(KernelBrowser $client, array $fields): Crawler
    {
        return $client->request('POST', '/examples/dependent-form', ['product_order' => $fields + ['_token' => $this->token($client)]]);
    }

    /**
     * What the browser sends when the user clicks the button.
     *
     * @param array<string, string> $fields
     */
    private function save(KernelBrowser $client, array $fields): Crawler
    {
        return $client->request('POST', '/examples/dependent-form', ['product_order' => $fields + ['_token' => $this->token($client), 'save' => 'save']]);
    }

    private function token(KernelBrowser $client): string
    {
        return $client->request('GET', '/examples/dependent-form')->filter('input[name="product_order[_token]"]')->attr('value');
    }
}
