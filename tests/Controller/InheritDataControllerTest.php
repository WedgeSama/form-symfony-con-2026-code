<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class InheritDataControllerTest extends WebTestCase
{
    public function testAddressFieldsAreInTheSubForm(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/inherit-data');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('input[name="contact_address[address][street]"]');
        self::assertSelectorExists('select[name="contact_address[address][country]"]');
    }

    public function testValidSubmitRedirectsAndShowsTheAddressOnTheContact(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/inherit-data');
        $client->submitForm('Save', [
            'contact_address[name]' => 'Ada',
            'contact_address[email]' => 'ada@example.com',
            'contact_address[phone][country]' => 'FR',
            'contact_address[phone][number]' => '6 99 66 33 22',
            'contact_address[address][street]' => '1 rue de la Paix',
            'contact_address[address][city]' => 'Paris',
            'contact_address[address][country]' => 'FR',
        ]);

        self::assertResponseRedirects('/examples/inherit-data');

        $client->followRedirect();
        self::assertSelectorTextContains('.form-data section:last-child', '"Paris"');
        self::assertSelectorTextContains('.form-data section:last-child', '1 rue de la Paix');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/inherit-data"]');
    }
}
