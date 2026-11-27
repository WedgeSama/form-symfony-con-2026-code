<?php

namespace App\Form\DataTransformer;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class PhoneNumberTransformer implements DataTransformerInterface
{
    public function __construct(
        private readonly PhoneNumberUtil $phoneNumberUtil,
        private readonly string $defaultRegion,
    ) {
    }

    public function transform(mixed $value): array
    {
        if (null === $value || '' === $value) {
            return ['country' => $this->defaultRegion, 'number' => null];
        }

        try {
            $number = $this->phoneNumberUtil->parse($value);
        } catch (NumberParseException $e) {
            throw new TransformationFailedException($e->getMessage(), 0, $e);
        }

        return [
            'country' => $this->phoneNumberUtil->getRegionCodeForNumber($number)
                ?? $this->phoneNumberUtil->getRegionCodeForCountryCode($number->getCountryCode()),
            'number' => $this->phoneNumberUtil->getNationalSignificantNumber($number),
        ];
    }

    public function reverseTransform(mixed $value): ?string
    {
        $national = trim($value['number'] ?? '');
        if ('' === $national) {
            return null;
        }

        try {
            $number = $this->phoneNumberUtil->parse($national, $value['country'] ?? $this->defaultRegion);
        } catch (NumberParseException $e) {
            throw new TransformationFailedException($e->getMessage(), 0, $e);
        }

        if (!$this->phoneNumberUtil->isValidNumber($number)) {
            throw new TransformationFailedException(\sprintf('"%s" is not a valid phone number.', $national));
        }

        return $this->phoneNumberUtil->format($number, PhoneNumberFormat::E164);
    }
}
