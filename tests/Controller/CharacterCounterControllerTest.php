<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CharacterCounterControllerTest extends WebTestCase
{
    public function testCountersAreShownUnderTheFields(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/character-counter');

        self::assertResponseIsSuccessful();
        self::assertSelectorCount(4, '.char-counter');
        self::assertSelectorCount(4, '[data-controller~="character-counter"]');
        self::assertSelectorTextContains('#counter_example_title_counter', '0/60');
        self::assertSame('60', $crawler->filter('#counter_example_title')->attr('maxlength'));
        self::assertNull($crawler->filter('#counter_example_slug')->attr('maxlength'));
    }

    public function testStimulusControllerIsLoaded(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/character-counter');

        self::assertStringContainsString('character-counter', $client->getResponse()->getContent());
        self::assertStringContainsString('character-counter_controller.js', $client->getResponse()->getContent());
    }

    public function testErrorsKeepTheCounterState(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/character-counter');
        $client->submitForm('Save', ['counter_example[title]' => 'short']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#counter_example_title_counter[data-state="short"]');
        self::assertSelectorTextContains('#counter_example_title_counter', '5/60');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/character-counter"]');
    }
}
