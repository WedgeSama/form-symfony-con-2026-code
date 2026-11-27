<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class TypeExtensionControllerTest extends WebTestCase
{
    public function testEmptySubmitIsValidatedByTheServer(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/type-extension');

        self::assertResponseIsSuccessful();
        self::assertCount(1, $crawler->filter('form[novalidate]'));

        $client->submitForm('Save');

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('.form-errors');
    }

    public function testLabelsHaveIcons(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/type-extension');

        self::assertSelectorExists('label i.icon-user');
        self::assertSelectorExists('label i.icon-mail');
        self::assertSelectorExists('label i.icon-phone');
    }

    public function testValidSubmitFillsTheDto(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/type-extension');
        $client->submitForm('Save', [
            'contact_icon[name]' => 'Ada',
            'contact_icon[email]' => 'ada@example.com',
            'contact_icon[phone][country]' => 'FR',
            'contact_icon[phone][number]' => '6 99 66 33 22',
        ]);

        self::assertResponseRedirects('/examples/type-extension');

        $client->followRedirect();
        self::assertSelectorTextContains('.form-data section:last-child', '+33699663322');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/type-extension"]');
    }
}
