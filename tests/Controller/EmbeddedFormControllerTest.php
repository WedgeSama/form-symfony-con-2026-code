<?php

namespace App\Tests\Controller;

use App\Entity\Article;
use App\Entity\Author;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class EmbeddedFormControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $schemaTool = new SchemaTool($this->entityManager);
        $metadata = $this->entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);
    }

    public function testTheFormHasTheFieldsOfTheAuthor(): void
    {
        $this->client->request('GET', '/examples/embedded-form');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('input[name="article[title]"]');
        self::assertSelectorExists('input[name="article[author][name]"]');
        self::assertSelectorExists('input[name="article[author][email]"]');
        self::assertSelectorTextContains('main', 'None.');
    }

    public function testInvalidAuthorShowsErrorsOnItsFields(): void
    {
        $this->client->request('GET', '/examples/embedded-form');
        $this->client->submitForm('Save', ['article[title]' => 'Forms', 'article[author][email]' => 'nope']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#article_author_name-container .form-errors');
        self::assertSelectorExists('#article_author_email-container .form-errors');
        self::assertSame(0, $this->entityManager->getRepository(Article::class)->count([]));
    }

    public function testValidSubmitSavesTheArticleAndItsNewAuthor(): void
    {
        $this->client->request('GET', '/examples/embedded-form');
        $this->client->submitForm('Save', [
            'article[title]' => 'Forms',
            'article[author][name]' => 'Ada',
            'article[author][email]' => 'ada@example.com',
        ]);

        self::assertResponseRedirects('/examples/embedded-form');

        $this->entityManager->clear();
        $article = $this->entityManager->getRepository(Article::class)->findOneBy(['title' => 'Forms']);
        self::assertInstanceOf(Article::class, $article);
        self::assertSame('Ada', $article->getAuthor()->getName());
        self::assertSame(1, $this->entityManager->getRepository(Author::class)->count([]));

        $this->client->followRedirect();
        self::assertSelectorTextContains('.flash', 'Article "Forms" saved');
        self::assertSelectorTextContains('.results', 'Forms, by Ada (ada@example.com)');
        self::assertSelectorTextContains('.form-data section:last-child', 'App\Entity\Author');
    }

    public function testIndexLinksToTheExample(): void
    {
        $this->client->request('GET', '/');

        self::assertSelectorExists('a[href="/examples/embedded-form"]');
    }
}
