<?php

namespace App\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;

final class NoHtml5ValidationExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        yield FormType::class;
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        if (!$view->parent) {
            $view->vars['attr']['novalidate'] = 'novalidate';
        }
    }
}
