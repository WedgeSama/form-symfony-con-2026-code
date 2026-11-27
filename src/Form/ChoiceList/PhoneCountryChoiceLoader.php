<?php

namespace App\Form\ChoiceList;

use libphonenumber\PhoneNumberUtil;
use Symfony\Component\Form\ChoiceList\Loader\AbstractChoiceLoader;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Exception\MissingResourceException;

final class PhoneCountryChoiceLoader extends AbstractChoiceLoader
{
    public function __construct(
        private readonly PhoneNumberUtil $phoneNumberUtil,
    ) {
    }

    /**
     * @return array<string, string> Region codes indexed by label
     */
    protected function loadChoices(): array
    {
        $choices = [];
        foreach ($this->phoneNumberUtil->getSupportedRegions() as $region) {
            try {
                $name = Countries::getName($region);
            } catch (MissingResourceException) {
                continue;
            }

            $choices[\sprintf('%s (+%d)', $name, $this->phoneNumberUtil->getCountryCodeForRegion($region))] = $region;
        }
        ksort($choices);

        return $choices;
    }

    protected function doLoadChoicesForValues(array $values, ?callable $value): array
    {
        if (null !== $value) {
            return parent::doLoadChoicesForValues($values, $value);
        }

        return array_values(array_filter($values, $this->isSupported(...)));
    }

    protected function doLoadValuesForChoices(array $choices): array
    {
        return array_map('strval', array_values(array_filter($choices, $this->isSupported(...))));
    }

    private function isSupported(mixed $region): bool
    {
        return \is_string($region) && 0 !== $this->phoneNumberUtil->getCountryCodeForRegion($region);
    }
}
