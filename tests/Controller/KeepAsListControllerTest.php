<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class KeepAsListControllerTest extends WebTestCase
{
    public function testTheTwoCollectionsHaveTheSameEntries(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/keep-as-list');

        self::assertResponseIsSuccessful();
        self::assertCount(4, $crawler->filter('input[name^="keep_as_list_example[without]"]'));
        self::assertCount(4, $crawler->filter('input[name^="keep_as_list_example[with]"]'));
        self::assertSelectorCount(8, 'button[data-action="collection-remove#remove"]');
        self::assertSelectorCount(2, '[data-controller~="collection-remove"]');
    }

    public function testRemovingAnEntryOfBothCollections(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/keep-as-list');

        $form = $crawler->selectButton('Save')->form();
        $form->remove('keep_as_list_example[without][1]');
        $form->remove('keep_as_list_example[with][1]');
        $client->submit($form);

        self::assertResponseRedirects('/examples/keep-as-list');

        $crawler = $client->followRedirect();
        $rows = $crawler->filter('.keys tbody tr')->each(static fn ($tr): array => $tr->filter('th, td')->each(static fn ($cell): string => trim($cell->text())));

        self::assertSame(['without', '0, 2, 3', 'no', '{"0":"php","2":"forms","3":"twig"}'], $rows[0]);
        self::assertSame(['with', '0, 1, 2', 'yes', '["php","forms","twig"]'], $rows[1]);
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/keep-as-list"]');
    }
}
