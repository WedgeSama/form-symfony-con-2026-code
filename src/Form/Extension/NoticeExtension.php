<?php

namespace App\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatableInterface;

final class NoticeExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [FormType::class];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'notice' => null,
            'notice_attr' => [],
            'notice_html' => false,
            'notice_translation_parameters' => [],
        ]);

        $resolver->setAllowedTypes('notice', ['string', 'null', TranslatableInterface::class]);
        $resolver->setAllowedTypes('notice_attr', 'array');
        $resolver->setAllowedTypes('notice_html', 'bool');
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $translationParameters = $options['notice_translation_parameters'];

        if ($view->parent && !$options['notice'] instanceof TranslatableInterface) {
            $translationParameters = array_merge($view->parent->vars['notice_translation_parameters'], $translationParameters);
        }

        $view->vars = array_replace($view->vars, [
            'notice' => $options['notice'],
            'notice_attr' => $options['notice_attr'],
            'notice_html' => $options['notice_html'],
            'notice_translation_parameters' => $translationParameters,
        ]);
    }
}
