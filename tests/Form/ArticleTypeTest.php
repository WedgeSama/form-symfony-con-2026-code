<?php

namespace App\Tests\Form;

use App\Entity\Article;
use App\Entity\Author;
use App\Form\ArticleType;
use App\Form\AuthorType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

final class ArticleTypeTest extends KernelTestCase
{
    public function testAuthorFormIsEmbedded(): void
    {
        $article = new Article();
        $form = $this->createForm($article);

        self::assertInstanceOf(AuthorType::class, $form->get('author')->getConfig()->getType()->getInnerType());
        self::assertSame(Author::class, $form->get('author')->getConfig()->getDataClass());
        self::assertSame($article->getAuthor(), $form->get('author')->getData());
        self::assertSame(['name', 'email'], array_keys($form->get('author')->all()));
    }

    public function testSubmitFillsTheArticleAndItsAuthor(): void
    {
        $article = new Article();
        $form = $this->createForm($article);
        $form->submit(['title' => 'Forms', 'author' => ['name' => 'Ada', 'email' => 'ada@example.com']]);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('Forms', $article->getTitle());
        self::assertSame('Ada', $article->getAuthor()->getName());
        self::assertSame('ada@example.com', $article->getAuthor()->getEmail());
    }

    public function testConstraintsOfTheAuthorAreShownOnTheFieldsOfTheEmbeddedForm(): void
    {
        $form = $this->createForm(new Article());
        $form->submit(['title' => 'Forms', 'author' => ['name' => '', 'email' => 'not an email']]);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('author')->get('name')->getErrors());
        self::assertCount(1, $form->get('author')->get('email')->getErrors());
        self::assertCount(0, $form->get('title')->getErrors());
    }

    public function testAuthorFormCanBeUsedAlone(): void
    {
        $author = new Author();
        $form = self::getContainer()->get(FormFactoryInterface::class)->create(AuthorType::class, $author, ['csrf_protection' => false]);
        $form->submit(['name' => 'Ada', 'email' => 'ada@example.com']);

        self::assertTrue($form->isValid());
        self::assertSame('Ada', $author->getName());
    }

    private function createForm(Article $article): FormInterface
    {
        if (!self::$booted) {
            self::bootKernel();
        }

        return self::getContainer()->get(FormFactoryInterface::class)->create(ArticleType::class, $article, ['csrf_protection' => false]);
    }
}
