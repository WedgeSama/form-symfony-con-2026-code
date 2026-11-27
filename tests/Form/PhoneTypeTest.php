<?php

namespace App\Tests\Form;

use App\Form\ChoiceList\PhoneCountryChoiceLoader;
use App\Form\PhoneType;
use libphonenumber\PhoneNumberUtil;
use Symfony\Component\Form\PreloadedExtension;
use Symfony\Component\Form\Test\TypeTestCase;

final class PhoneTypeTest extends TypeTestCase
{
    protected function getExtensions(): array
    {
        return [new PreloadedExtension([new PhoneType($util = PhoneNumberUtil::getInstance(), new PhoneCountryChoiceLoader($util))], [])];
    }

    public function testSplitsE164NumberIntoCountryAndNumber(): void
    {
        $form = $this->factory->create(PhoneType::class, '+33699663322');

        self::assertSame('FR', $form->get('country')->getData());
        self::assertSame('699663322', $form->get('number')->getData());
    }

    public function testSubmitBuildsE164Number(): void
    {
        $form = $this->factory->create(PhoneType::class);
        $form->submit(['country' => 'FR', 'number' => '06 99 66 33 22']);

        self::assertTrue($form->isSynchronized());
        self::assertSame('+33699663322', $form->getData());
    }

    public function testNumberWithoutLeadingZero(): void
    {
        $form = $this->factory->create(PhoneType::class);
        $form->submit(['country' => 'GB', 'number' => '7911 123456']);

        self::assertSame('+447911123456', $form->getData());
    }

    public function testInvalidNumberIsNotSynchronized(): void
    {
        $form = $this->factory->create(PhoneType::class);
        $form->submit(['country' => 'FR', 'number' => '12']);

        self::assertFalse($form->isSynchronized());
    }

    public function testEmptyNumberGivesNull(): void
    {
        $form = $this->factory->create(PhoneType::class);
        $form->submit(['country' => 'FR', 'number' => '']);

        self::assertTrue($form->isSynchronized());
        self::assertNull($form->getData());
    }
}
