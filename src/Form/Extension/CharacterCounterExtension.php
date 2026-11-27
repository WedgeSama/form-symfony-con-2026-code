<?php

namespace App\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CharacterCounterExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [TextType::class];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefault('counter', true);
        $resolver->setAllowedTypes('counter', 'bool');

        $resolver->setOptions('counter_options', static function (OptionsResolver $counterOptions): void {
            $counterOptions->setDefaults(['min' => null, 'max' => null, 'html_attributes' => true]);
            $counterOptions->setAllowedTypes('min', ['null', 'int']);
            $counterOptions->setAllowedTypes('max', ['null', 'int']);
            $counterOptions->setAllowedTypes('html_attributes', 'bool');

            $counterOptions->setNormalizer('min', static function (Options $options, ?int $min): ?int {
                if (null !== $min && $min < 1) {
                    throw new InvalidOptionsException('The "min" option of "counter_options" must be at least 1.');
                }

                return $min;
            });
            $counterOptions->setNormalizer('max', static function (Options $options, ?int $max): ?int {
                if (null !== $max && $max < 1) {
                    throw new InvalidOptionsException('The "max" option of "counter_options" must be at least 1.');
                }
                if (null !== $max && null !== $options['min'] && $max < $options['min']) {
                    throw new InvalidOptionsException('The "max" option of "counter_options" must not be lower than "min".');
                }

                return $max;
            });
        });
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        ['min' => $min, 'max' => $max, 'html_attributes' => $htmlAttributes] = $options['counter_options'];
        $enabled = $options['counter'];

        if ($enabled && $htmlAttributes) {
            $view->vars['attr'] += array_filter(['minlength' => $min, 'maxlength' => $max]);
        }

        $length = \is_string($view->vars['value']) ? mb_strlen($view->vars['value']) : 0;

        $view->vars = array_replace($view->vars, [
            'counter' => $enabled && (null !== $min || null !== $max),
            'counter_min' => $min,
            'counter_max' => $max,
            'counter_length' => $length,
            'counter_state' => self::state($length, $min, $max),
        ]);
    }

    private static function state(int $length, ?int $min, ?int $max): string
    {
        if (null !== $max && $length > $max) {
            return 'long';
        }
        if (null !== $min && $length < $min) {
            return 'short';
        }

        return null !== $min ? 'valid' : 'neutral';
    }
}
