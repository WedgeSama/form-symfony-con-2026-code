<?php

namespace App\Tests\Twig;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormFactoryInterface;
use Twig\Environment;

final class FormNoticeExtensionTest extends KernelTestCase
{
    public function testFormNoticeRendersTheNoticeBlock(): void
    {
        self::assertSame(
            '<div id="form_name_notice" class="form-notice">Be careful</div>',
            $this->render('{{ form_notice(form.name) }}', ['notice' => 'Be careful']),
        );
    }

    public function testFormNoticeIsEmptyWithoutNotice(): void
    {
        self::assertSame('', $this->render('{{ form_notice(form.name) }}', []));
    }

    public function testFormNoticeAcceptsVariables(): void
    {
        $html = $this->render("{{ form_notice(form.name, {element: 'p', notice_attr: {class: 'big'}}) }}", ['notice' => 'Be careful']);

        self::assertSame('<p id="form_name_notice" class="big form-notice">Be careful</p>', $html);
    }

    private function render(string $template, array $options): string
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false])
            ->add('name', TextType::class, $options)
            ->getForm();

        return self::getContainer()->get(Environment::class)
            ->createTemplate($template)
            ->render(['form' => $form->createView()]);
    }
}
