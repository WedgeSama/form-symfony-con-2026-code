<?php

namespace App\Tests\Form\Extension;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\Validator\Constraints\NotBlank;
use Twig\Environment;

final class NoticeExtensionTest extends KernelTestCase
{
    public function testViewVariablesOfTheNotice(): void
    {
        $view = $this->createForm(['notice' => 'Hello', 'notice_attr' => ['class' => 'x'], 'notice_html' => true])->createView();

        self::assertSame('Hello', $view['name']->vars['notice']);
        self::assertSame(['class' => 'x'], $view['name']->vars['notice_attr']);
        self::assertTrue($view['name']->vars['notice_html']);
    }

    public function testNoNoticeByDefault(): void
    {
        $form = $this->createForm([]);
        $html = $this->twig('{{ form_row(form.name) }}', $form);

        self::assertNull($form->createView()['name']->vars['notice']);
        self::assertStringNotContainsString('form-notice', $html);
        self::assertStringNotContainsString('_notice', $html);
    }

    public function testTranslationParametersAreInheritedFromTheParent(): void
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false, 'notice_translation_parameters' => ['%a%' => '1', '%b%' => '1']])
            ->add('name', TextType::class, ['notice_translation_parameters' => ['%b%' => '2']])
            ->getForm();

        self::assertSame(['%a%' => '1', '%b%' => '2'], $form->createView()['name']->vars['notice_translation_parameters']);
    }

    public function testNoticeMustBeAStringOrTranslatable(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->createForm(['notice' => ['not a string']]);
    }

    public function testRowOrder(): void
    {
        $form = $this->createForm(['help' => 'The help', 'notice' => 'The notice', 'constraints' => [new NotBlank()]]);
        $form->submit(['name' => '']);
        $html = $this->twig('{{ form_row(form.name) }}', $form);

        $positions = array_map(fn (string $needle) => strpos($html, $needle), [
            '<label', 'The help', '<input', 'This value should not be blank.', 'The notice',
        ]);

        self::assertNotContains(false, $positions);
        $sorted = $positions;
        sort($sorted);
        self::assertSame($sorted, $positions, 'Order: label, help, widget, errors, notice.');
    }

    public function testRowKeepsAttributesAndLinksTheNotice(): void
    {
        $form = $this->createForm(['help' => 'The help', 'notice' => 'The notice', 'notice_attr' => ['class' => 'mine', 'data-n' => '1']]);
        $html = $this->twig('{{ form_row(form.name) }}', $form);

        self::assertStringContainsString('<div id="form_name_notice" class="mine form-notice" data-n="1">The notice</div>', $html);
        self::assertStringContainsString('aria-describedby="form_name_help form_name_notice"', $html);
    }

    public function testHtmlNotice(): void
    {
        $escaped = $this->twig('{{ form_notice(form.name) }}', $this->createForm(['notice' => '<b>Bold</b>']));
        $raw = $this->twig('{{ form_notice(form.name) }}', $this->createForm(['notice' => '<b>Bold</b>', 'notice_html' => true]));

        self::assertStringContainsString('&lt;b&gt;Bold&lt;/b&gt;', $escaped);
        self::assertStringContainsString('<b>Bold</b>', $raw);
    }

    private function createForm(array $options): FormInterface
    {
        self::bootKernel();

        return self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false])
            ->add('name', TextType::class, $options)
            ->getForm();
    }

    private function twig(string $template, FormInterface $form): string
    {
        return self::getContainer()->get(Environment::class)
            ->createTemplate($template)
            ->render(['form' => $form->createView()]);
    }
}
