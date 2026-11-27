<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class EmbeddableControllerTest extends WebTestCase
{
    public function testAddressFieldsAreInTheSubForm(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/embeddable');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('input[name="customer[address][street]"]');
        self::assertSelectorExists('select[name="customer[address][country]"]');
    }

    public function testValidSubmitRedirectsAndShowsTheAddressObject(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/embeddable');
        $client->submitForm('Save', [
            'customer[name]' => 'Ada',
            'customer[email]' => 'ada@example.com',
            'customer[address][street]' => '1 rue de la Paix',
            'customer[address][city]' => 'Paris',
            'customer[address][country]' => 'FR',
        ]);

        self::assertResponseRedirects('/examples/embeddable');

        $client->followRedirect();
        self::assertSelectorTextContains('.form-data section:last-child', 'App\Entity\Address');
        self::assertSelectorTextContains('.form-data section:last-child', '"Paris"');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/embeddable"]');
    }
}
