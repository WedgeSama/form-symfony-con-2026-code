<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class NoticeControllerTest extends WebTestCase
{
    public function testEachFieldHasAHelpAndANotice(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/notice');

        self::assertResponseIsSuccessful();
        self::assertSelectorCount(3, '.form-row .help-text');
        self::assertSelectorCount(3 + 1, '.form-notice');
        self::assertSelectorExists('.form-notice strong');
        self::assertSelectorExists('.form-notice.is-warning');
    }

    public function testErrorsAreBetweenTheWidgetAndTheNotice(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/notice');
        $client->submitForm('Save');

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#contact_notice_name-container input + .form-errors + .form-notice');
    }

    public function testValidSubmitRedirects(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/notice');
        $client->submitForm('Save', [
            'contact_notice[name]' => 'Ada',
            'contact_notice[email]' => 'ada@example.com',
            'contact_notice[phone][country]' => 'FR',
            'contact_notice[phone][number]' => '6 99 66 33 22',
        ]);

        self::assertResponseRedirects('/examples/notice');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/notice"]');
    }
}
