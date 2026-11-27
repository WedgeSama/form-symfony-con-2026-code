<?php

namespace App\Tests\Form;

use App\Form\KeepAsListExampleType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Twig\Environment;

final class KeepAsListExampleTypeTest extends KernelTestCase
{
    private const TAGS = ['php', 'symfony', 'forms', 'twig'];

    public function testWithoutKeepAsListTheEntriesKeepTheirKeys(): void
    {
        $form = $this->createForm();
        $form->submit(['without' => [0 => 'php', 2 => 'forms', 3 => 'twig'], 'with' => self::TAGS]);

        self::assertTrue($form->isValid());
        self::assertSame([0 => 'php', 2 => 'forms', 3 => 'twig'], $form->get('without')->getData());
        self::assertFalse(array_is_list($form->get('without')->getData()));
        self::assertSame('{"0":"php","2":"forms","3":"twig"}', json_encode($form->get('without')->getData()));
        self::assertSame(['0', '2', '3'], array_map('strval', array_keys($form->get('without')->all())));
    }

    public function testWithKeepAsListTheEntriesAreRenumbered(): void
    {
        $form = $this->createForm();
        $form->submit(['without' => self::TAGS, 'with' => [0 => 'php', 2 => 'forms', 3 => 'twig']]);

        self::assertTrue($form->isValid());
        self::assertSame(['php', 'forms', 'twig'], $form->get('with')->getData());
        self::assertTrue(array_is_list($form->get('with')->getData()));
        self::assertSame('["php","forms","twig"]', json_encode($form->get('with')->getData()));
        self::assertSame(['0', '1', '2'], array_map('strval', array_keys($form->get('with')->all())));
    }

    public function testRemovingTheLastEntryNeedsNoRenumbering(): void
    {
        $form = $this->createForm();
        $form->submit(['without' => [0 => 'php', 1 => 'symfony', 2 => 'forms'], 'with' => [0 => 'php', 1 => 'symfony', 2 => 'forms']]);

        self::assertSame($form->get('without')->getData(), $form->get('with')->getData());
        self::assertTrue(array_is_list($form->get('without')->getData()));
    }

    public function testEditedEntriesAreKeptWhenRenumbering(): void
    {
        $form = $this->createForm();
        $form->submit(['without' => self::TAGS, 'with' => [0 => 'php', 2 => 'FORMS', 3 => 'twig']]);

        self::assertSame(['php', 'FORMS', 'twig'], $form->get('with')->getData());
    }

    public function testEntriesAreRenderedWithARemoveButton(): void
    {
        $html = $this->twig($this->createForm());

        self::assertSame(2, substr_count($html, 'data-controller="collection-remove"'));
        self::assertSame(8, substr_count($html, 'data-action="collection-remove#remove"'));
        self::assertSame(8, substr_count($html, 'data-collection-entry'));
        self::assertStringContainsString('class="removable-entry"', $html);
        self::assertStringContainsString('name="form[with][3]"', $html);
        self::assertStringContainsString('Remove', $html);
    }

    private function createForm(): FormInterface
    {
        self::bootKernel();

        return self::getContainer()->get(FormFactoryInterface::class)
            ->createNamed('form', KeepAsListExampleType::class, ['without' => self::TAGS, 'with' => self::TAGS], ['csrf_protection' => false]);
    }

    private function twig(FormInterface $form): string
    {
        return self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form(form) }}')
            ->render(['form' => $form->createView()]);
    }
}
