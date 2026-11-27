<?php

namespace App\Tests\Form\Extension;

use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Twig\Environment;

final class NoHtml5ValidationExtensionTest extends KernelTestCase
{
    public function testFormTagHasNovalidate(): void
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)->create(ContactType::class, null, ['csrf_protection' => false]);
        $html = self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form(form) }}')
            ->render(['form' => $form->createView()]);

        self::assertMatchesRegularExpression('/<form [^>]*novalidate="novalidate"/', $html);
        self::assertDoesNotMatchRegularExpression('/<(input|select|button)[^>]*novalidate/', $html);
    }

    public function testAttrOfTheFormIsKept(): void
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)->create(ContactType::class, null, ['csrf_protection' => false, 'attr' => ['data-x' => '1']]);
        $html = self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form_start(form) }}')
            ->render(['form' => $form->createView()]);

        self::assertStringContainsString('data-x="1"', $html);
        self::assertStringContainsString('novalidate="novalidate"', $html);
    }
}
