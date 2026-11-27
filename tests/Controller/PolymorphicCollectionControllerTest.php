<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PolymorphicCollectionControllerTest extends WebTestCase
{
    public function testThePageStartsWithABlockOfEachType(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/polymorphic-collection');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('textarea[name="page[blocks][0][content]"]');
        self::assertSelectorExists('input[type="color"][name="page[blocks][1][color]"][value="#c0392b"]');
        self::assertSelectorCount(2, '.block-entry');
        self::assertSelectorCount(2, 'button[data-action="polymorphic-collection#add"]');
        self::assertSelectorTextContains('.form-data section:first-child', 'App\Dto\TextBlock');
        self::assertSelectorTextContains('.form-data section:first-child', 'App\Dto\ColorBlock');
    }

    public function testSubmitWithAddedAndRemovedBlocks(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/polymorphic-collection');

        $values = $crawler->selectButton('Save')->form()->getPhpValues();
        $blocks = $values['page']['blocks'];
        $values['page']['blocks'] = [
            1 => $blocks[1],
            2 => ['type' => 'color', 'color' => '#00ff00'],
        ];
        $client->request('POST', '/examples/polymorphic-collection', $values);

        self::assertResponseRedirects('/examples/polymorphic-collection');

        $client->followRedirect();
        $after = $client->getCrawler()->filter('.form-data section:last-child')->text();
        self::assertStringContainsString('#00ff00', $after);
        self::assertStringNotContainsString('App\Dto\TextBlock', $after);
        self::assertSame(2, substr_count($after, 'App\Dto\ColorBlock'));
    }

    public function testInvalidBlockShowsItsErrors(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/examples/polymorphic-collection');

        $values = $crawler->selectButton('Save')->form()->getPhpValues();
        $values['page']['blocks'][0]['content'] = '';
        $values['page']['blocks'][1]['color'] = 'red';
        $client->request('POST', '/examples/polymorphic-collection', $values);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#page_blocks_0_content-container .form-errors');
        self::assertSelectorExists('#page_blocks_1_color-container .form-errors');
    }

    public function testIndexLinksToTheExample(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/polymorphic-collection"]');
    }
}
