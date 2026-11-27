<?php

namespace App\Tests\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ContactControllerTest extends WebTestCase
{
    public function testFormDataIsShownBeforeAndAfterSubmit(): void
    {
        $client = static::createClient();
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $schemaTool = new SchemaTool($entityManager);
        $metadata = $entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);

        $client->request('GET', '/examples/data-transformer');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.form-data section:first-child pre', 'App\Entity\Contact');
        self::assertSelectorTextContains('.form-data section:last-child', 'Not submitted yet.');

        $client->submitForm('Save', [
            'contact[name]' => 'Ada',
            'contact[email]' => 'ada@example.com',
            'contact[phone][country]' => 'FR',
            'contact[phone][number]' => '06 99 66 33 22',
        ]);
        self::assertResponseRedirects('/examples/data-transformer');

        $client->followRedirect();
        self::assertSelectorTextContains('.form-data section:first-child pre', 'name: null');
        self::assertSelectorTextContains('.form-data section:last-child pre', '"Ada"');
        self::assertSelectorTextContains('.form-data section:last-child pre', '"+33699663322"');
    }

    public function testInvalidSubmitShowsDataAfterSubmit(): void
    {
        $client = static::createClient();

        $client->request('GET', '/examples/data-transformer');
        $client->submitForm('Save', [
            'contact[name]' => '',
            'contact[email]' => 'ada@example.com',
            'contact[phone][country]' => 'FR',
            'contact[phone][number]' => '12',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('.form-data section:last-child pre', 'email: "ada@example.com"');
    }
}
