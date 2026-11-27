<?php

namespace App\Form\TypeGuesser;

use App\Entity\DateTimeWindow;
use App\Form\DateTimeWindowType;
use Symfony\Component\Form\FormTypeGuesserInterface;
use Symfony\Component\Form\Guess\Guess;
use Symfony\Component\Form\Guess\TypeGuess;
use Symfony\Component\Form\Guess\ValueGuess;
use Symfony\Component\PropertyInfo\PropertyInfoExtractorInterface;

final class DateTimeWindowTypeGuesser implements FormTypeGuesserInterface
{
    public function __construct(
        private readonly PropertyInfoExtractorInterface $propertyInfo,
    ) {
    }

    public function guessType(string $class, string $property): ?TypeGuess
    {
        $type = $this->propertyInfo->getType($class, $property);

        if (null === $type || !$type->isIdentifiedBy(DateTimeWindow::class)) {
            return null;
        }

        return new TypeGuess(DateTimeWindowType::class, [], Guess::HIGH_CONFIDENCE);
    }

    public function guessRequired(string $class, string $property): ?ValueGuess
    {
        return null;
    }

    public function guessMaxLength(string $class, string $property): ?ValueGuess
    {
        return null;
    }

    public function guessPattern(string $class, string $property): ?ValueGuess
    {
        return null;
    }
}
