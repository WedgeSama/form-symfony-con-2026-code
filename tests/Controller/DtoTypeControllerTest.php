<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DtoTypeControllerTest extends WebTestCase
{
    public function testChoicesAreLoadedWithOneCallPerDtoClass(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/dto-type');

        self::assertResponseIsSuccessful();
        self::assertCount(5 + 1, $crawler->filter('#dto_example_product option'));
        self::assertCount(4, $crawler->filter('#dto_example_suppliers option'));
        self::assertSelectorTextContains('#dto_example_suppliers', 'Acme Europe (FR)');

        $calls = $crawler->filter('.http-calls')->first()->filter('li')->each(static fn ($li): string => $li->text());
        self::assertSame(['GET /products', 'GET /suppliers'], $calls);
    }

    public function testInvalidSubmitLoadsTheSubmittedDtosThenTheChoices(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/dto-type');
        $crawler = $client->submitForm('Save', ['dto_example[product]' => '3']);

        self::assertResponseStatusCodeSame(422);
        $calls = $crawler->filter('.http-calls')->first()->filter('li')->each(static fn ($li): string => $li->text());
        self::assertSame('GET /products?ids=3', $calls[0]);
        self::assertContains('GET /products', $calls);
    }

    public function testValidSubmitRedirectsAndShowsTheDtos(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/dto-type');
        $form = $client->getCrawler()->selectButton('Save')->form();
        $form['dto_example[product]'] = '2';
        $form['dto_example[suppliers]'] = ['1', '4'];
        $client->submit($form);

        self::assertResponseRedirects('/examples/dto-type');

        $crawler = $client->followRedirect();
        self::assertSelectorTextContains('.form-data section:last-child', 'App\Sdk\Dto\Product');
        self::assertSelectorTextContains('.form-data section:last-child', 'Wireless mouse');
        self::assertSelectorTextContains('.form-data section:last-child', 'Initech');
        self::assertStringContainsString('GET /products?ids=2', $crawler->filter('.http-calls')->last()->text());
        self::assertStringContainsString('GET /suppliers?ids=1,4', $crawler->filter('.http-calls')->last()->text());
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/dto-type"]');
    }
}
