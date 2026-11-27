<?php

namespace App\Tests\Form\TypeGuesser;

use App\Entity\Event;
use App\Form\DateTimeWindowType;
use App\Form\EventType;
use App\Form\TypeGuesser\DateTimeWindowTypeGuesser;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\Guess\Guess;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyInfoExtractor;

final class DateTimeWindowTypeGuesserTest extends KernelTestCase
{
    public function testGuessesTypeOfDateTimeWindowProperty(): void
    {
        $guess = $this->createGuesser()->guessType(Event::class, 'occurAt');

        self::assertSame(DateTimeWindowType::class, $guess?->getType());
        self::assertSame(Guess::HIGH_CONFIDENCE, $guess->getConfidence());
    }

    public function testIgnoresOtherProperties(): void
    {
        self::assertNull($this->createGuesser()->guessType(Event::class, 'title'));
        self::assertNull($this->createGuesser()->guessType(Event::class, 'unknown'));
    }

    public function testEventFormUsesGuessedType(): void
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)->create(EventType::class, new Event(), ['csrf_protection' => false]);

        self::assertInstanceOf(DateTimeWindowType::class, $form->get('occurAt')->getConfig()->getType()->getInnerType());
    }

    public function testSubmitFillsEmbeddedObject(): void
    {
        self::bootKernel();
        $event = new Event();
        $form = self::getContainer()->get(FormFactoryInterface::class)->create(EventType::class, $event, ['csrf_protection' => false]);
        $form->submit([
            'title' => 'Talk',
            'occurAt' => [
                'start' => ['date' => '2026-11-24', 'time' => '09:00'],
                'end' => ['date' => '2026-11-24', 'time' => '10:00'],
            ],
        ]);

        self::assertTrue($form->isValid());
        self::assertSame('2026-11-24 10:00', $event->getOccurAt()->getEnd()->format('Y-m-d H:i'));
    }

    public function testEndMustBeAfterStart(): void
    {
        self::bootKernel();
        $form = self::getContainer()->get(FormFactoryInterface::class)->create(EventType::class, new Event(), ['csrf_protection' => false]);
        $form->submit([
            'title' => 'Talk',
            'occurAt' => [
                'start' => ['date' => '2026-11-24', 'time' => '10:00'],
                'end' => ['date' => '2026-11-24', 'time' => '09:00'],
            ],
        ]);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('occurAt')->get('end')->getErrors());
    }

    private function createGuesser(): DateTimeWindowTypeGuesser
    {
        return new DateTimeWindowTypeGuesser(new PropertyInfoExtractor([], [new ReflectionExtractor()]));
    }
}
