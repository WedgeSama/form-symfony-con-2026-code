<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class FormAttributesControllerTest extends WebTestCase
{
    public function testTheFormIsBuiltFromTheAttributes(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/form-attributes');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('input[name="registration[name]"]');
        self::assertSelectorExists('input[type="email"][name="registration[email]"]');
        self::assertSelectorExists('input[name="registration[seats]"]');
        self::assertSelectorExists('select[name="registration[plan]"]');
        self::assertSelectorExists('input[type="checkbox"][name="registration[terms]"]');
        self::assertSelectorTextContains('main', 'Number of seats');
        self::assertSame(['name', 'email', 'seats', 'plan', 'terms'], $crawler->filter('.keys tbody th')->each(static fn ($th): string => $th->text()));
    }

    public function testInvalidSubmitShowsTheErrors(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/form-attributes');
        $client->submitForm('Register', ['registration[name]' => 'A', 'registration[email]' => 'nope']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#registration_name-container .form-errors');
        self::assertSelectorExists('#registration_email-container .form-errors');
        self::assertSelectorTextContains('#registration_terms-container .form-errors', 'You must accept the terms.');
    }

    public function testValidSubmitRedirectsAndShowsTheObject(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/form-attributes');
        $client->submitForm('Register', [
            'registration[name]' => 'Ada',
            'registration[email]' => 'ada@example.com',
            'registration[seats]' => '4',
            'registration[plan]' => 'team',
            'registration[terms]' => '1',
        ]);

        self::assertResponseRedirects('/examples/form-attributes');

        $client->followRedirect();
        self::assertSelectorTextContains('.form-data section:last-child', 'App\Dto\Registration');
        self::assertSelectorTextContains('.form-data section:last-child', '"Ada"');
        self::assertSelectorTextContains('.form-data section:last-child', 'App\Dto\Plan');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/form-attributes"]');
    }
}
