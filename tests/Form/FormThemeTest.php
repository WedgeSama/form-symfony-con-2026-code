<?php

namespace App\Tests\Form;

use App\Form\DateTimeWindowType;
use App\Form\PhoneType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormFactoryInterface;
use Twig\Environment;

final class FormThemeTest extends KernelTestCase
{
    public function testRowKeepsRowAttrAndAddsThemeClass(): void
    {
        $html = $this->render('form_row(form.name)', [
            'row_attr' => ['class' => 'mine', 'data-row' => 'x'],
            'label_attr' => ['data-label' => 'y'],
            'help' => 'Some help',
            'help_attr' => ['data-help' => 'z'],
            'attr' => ['data-widget' => 'w'],
        ]);

        self::assertStringContainsString('class="form-row mine"', $html);
        self::assertStringContainsString('data-row="x"', $html);
        self::assertStringContainsString('data-label="y"', $html);
        self::assertStringContainsString('data-help="z"', $html);
        self::assertStringContainsString('data-widget="w"', $html);
    }

    public function testPhoneWidgetKeepsAttr(): void
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false])
            ->add('phone', PhoneType::class, ['attr' => ['class' => 'mine', 'data-x' => '1'], 'row_attr' => ['id' => 'row']])
            ->getForm();
        $html = self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form_row(form.phone) }}')
            ->render(['form' => $form->createView()]);

        self::assertStringContainsString('class="phone-widget mine"', $html);
        self::assertStringContainsString('data-x="1"', $html);
        self::assertStringContainsString('id="row"', $html);
    }

    public function testDateTimeWindowWidgetKeepsAttrAndShowsBothRows(): void
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false])
            ->add('window', DateTimeWindowType::class, ['attr' => ['class' => 'mine', 'data-x' => '1']])
            ->getForm();
        $html = self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form_row(form.window) }}')
            ->render(['form' => $form->createView()]);

        self::assertStringContainsString('class="date-time-window-widget mine"', $html);
        self::assertStringContainsString('data-x="1"', $html);
        self::assertStringContainsString('name="form[window][start][date]"', $html);
        self::assertStringContainsString('name="form[window][end][time]"', $html);
    }

    private function render(string $expression, array $options): string
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false])
            ->add('name', TextType::class, $options)
            ->getForm();

        return self::getContainer()->get(Environment::class)
            ->createTemplate('{{ '.$expression.' }}')
            ->render(['form' => $form->createView()]);
    }
}
