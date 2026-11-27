<?php

namespace App\Tests\Form\Extension;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Twig\Environment;

final class LabelIconExtensionTest extends KernelTestCase
{
    public function testLabelContainsIconTag(): void
    {
        $html = $this->render(['icon' => 'bi bi-person']);

        self::assertStringContainsString('<label for="form_name" class="required"><i class="bi bi-person" aria-hidden="true"></i>Name</label>', $html);
    }

    public function testNoIconByDefault(): void
    {
        self::assertStringNotContainsString('<i ', $this->render([]));
    }

    public function testIconMustBeAString(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->render(['icon' => ['bi']]);
    }

    private function render(array $options): string
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false])
            ->add('name', TextType::class, $options)
            ->add('save', SubmitType::class)
            ->getForm();

        return self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form(form) }}')
            ->render(['form' => $form->createView()]);
    }
}
