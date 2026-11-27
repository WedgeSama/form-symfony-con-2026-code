<?php

namespace App\Tests\Form;

use App\Dto\Plan;
use App\Dto\Registration;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\DataClassType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

final class RegistrationFormTest extends KernelTestCase
{
    public function testTheClassIsAFormType(): void
    {
        $form = $this->createForm();

        self::assertInstanceOf(DataClassType::class, $form->getConfig()->getType()->getInnerType());
        self::assertSame(Registration::class, $form->getConfig()->getDataClass());
        self::assertSame('registration', $form->getName());
    }

    public function testFieldsAreTheProperties(): void
    {
        $form = $this->createForm();
        $types = array_map(static fn (FormInterface $field): string => $field->getConfig()->getType()->getInnerType()::class, iterator_to_array($form));

        self::assertSame(['name', 'email', 'seats', 'plan', 'terms'], array_keys($types));
        self::assertSame(TextType::class, $types['name']);
        self::assertSame(EmailType::class, $types['email']);
        self::assertSame(IntegerType::class, $types['seats']);
        self::assertSame(EnumType::class, $types['plan']);
        self::assertSame(CheckboxType::class, $types['terms']);
    }

    public function testOptionsOfTheAttribute(): void
    {
        $view = $this->createForm()->createView();

        self::assertSame('Number of seats', $view['seats']->vars['label']);
        self::assertSame('We send the confirmation to this address.', $view['email']->vars['help']);
        self::assertSame('I accept the terms', $view['terms']->vars['label']);
    }

    public function testNameOfTheFieldCanDifferFromTheProperty(): void
    {
        $form = $this->createForm();

        self::assertSame('acceptTerms', (string) $form->get('terms')->getConfig()->getPropertyPath());
        self::assertFalse($form->has('acceptTerms'));
    }

    public function testSubmitFillsTheObject(): void
    {
        $registration = new Registration();
        $form = $this->createForm($registration);
        $form->submit(['name' => 'Ada', 'email' => 'ada@example.com', 'seats' => '3', 'plan' => 'pro', 'terms' => '1']);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('Ada', $registration->name);
        self::assertSame('ada@example.com', $registration->email);
        self::assertSame(3, $registration->seats);
        self::assertSame(Plan::Pro, $registration->plan);
        self::assertTrue($registration->acceptTerms);
    }

    public function testConstraintsOfTheClassAreChecked(): void
    {
        $form = $this->createForm();
        $form->submit(['name' => 'A', 'email' => 'nope', 'seats' => '11', 'plan' => 'free']);

        self::assertFalse($form->isValid());
        foreach (['name', 'email', 'seats'] as $field) {
            self::assertCount(1, $form->get($field)->getErrors(), $field);
        }
        self::assertCount(1, $form->get('terms')->getErrors());
        self::assertSame('You must accept the terms.', $form->get('terms')->getErrors()[0]->getMessage());
    }

    private function createForm(?Registration $registration = null): FormInterface
    {
        if (!self::$booted) {
            self::bootKernel();
        }

        return self::getContainer()->get(FormFactoryInterface::class)->create(Registration::class, $registration ?? new Registration(), ['csrf_protection' => false]);
    }
}
