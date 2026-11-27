<?php

namespace App\Tests\Form\Extension;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Exception\LogicException;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Twig\Environment;

final class SplitDateTimeExtensionTest extends KernelTestCase
{
    public function testDateAndTimeAreTwoInputs(): void
    {
        $form = $this->createForm([]);
        $html = $this->render($form);

        self::assertTrue($form->get('at')->has('date'));
        self::assertTrue($form->get('at')->has('time'));
        self::assertStringContainsString('type="date"', $html);
        self::assertStringContainsString('type="time"', $html);
        self::assertStringNotContainsString('datetime-local', $html);
        self::assertStringContainsString('class="datetime-widget"', $html);
    }

    public function testSubmit(): void
    {
        $form = $this->createForm(['input' => 'datetime_immutable']);
        $form->submit(['at' => ['date' => '2026-11-24', 'time' => '09:30']]);

        self::assertTrue($form->isValid());
        self::assertSame('2026-11-24 09:30', $form->get('at')->getData()->format('Y-m-d H:i'));
    }

    public function testCanGetOneInputBack(): void
    {
        $form = $this->createForm(['widget' => 'single_text', 'date_widget' => null, 'time_widget' => null]);
        $html = $this->render($form);

        self::assertFalse($form->get('at')->has('date'));
        self::assertStringContainsString('type="datetime-local"', $html);
    }

    public function testSingleTextAloneIsRefusedBySymfony(): void
    {
        $this->expectException(LogicException::class);

        $this->createForm(['widget' => 'single_text']);
    }

    private function createForm(array $options): FormInterface
    {
        self::bootKernel();

        return self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, null, ['csrf_protection' => false])
            ->add('at', DateTimeType::class, $options)
            ->getForm();
    }

    private function render(FormInterface $form): string
    {
        return self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form_widget(form.at) }}')
            ->render(['form' => $form->createView()]);
    }
}
