<?php

namespace App\Form;

use App\Form\DataTransformer\PhoneNumberTransformer;
use libphonenumber\PhoneNumberUtil;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Exception\MissingResourceException;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class PhoneType extends AbstractType
{
    public function __construct(
        private readonly PhoneNumberUtil $phoneNumberUtil,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('country', ChoiceType::class, [
                'choices' => $this->getCountryChoices(),
                'label' => false,
            ])
            ->add('number', TelType::class, [
                'label' => false,
                'required' => $options['required'],
                'attr' => ['placeholder' => '699663322'],
            ])
            ->addModelTransformer(new PhoneNumberTransformer($this->phoneNumberUtil, $options['default_region']))
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'error_bubbling' => false,
            'default_region' => 'FR',
            'invalid_message' => 'This is not a valid phone number.',
            'empty_data' => static fn (): array => ['country' => null, 'number' => null],
        ]);
        $resolver->setAllowedTypes('default_region', 'string');
    }

    /**
     * @return array<string, string> Labels like "France (+33)" indexed to region codes
     */
    private function getCountryChoices(): array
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
}
