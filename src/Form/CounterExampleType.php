<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

final class CounterExampleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'help' => 'Minimum and maximum: the browser stops typing at the maximum.',
                'counter_options' => ['min' => 10, 'max' => 60],
                'constraints' => [new NotBlank(), new Length(min: 10, max: 60)],
            ])
            ->add('summary', TextareaType::class, [
                'help' => 'Maximum only: the counter stays neutral.',
                'counter_options' => ['max' => 200],
                'constraints' => [new Length(max: 200)],
            ])
            ->add('comment', TextareaType::class, [
                'help' => 'Minimum only, with the HTML attribute "minlength".',
                'counter_options' => ['min' => 20],
                'constraints' => [new NotBlank(), new Length(min: 20)],
            ])
            ->add('slug', TextType::class, [
                'help' => 'No "maxlength" attribute: type more than 12 characters to see the "too long" state.',
                'counter_options' => ['max' => 12, 'html_attributes' => false],
                'constraints' => [new Length(max: 12)],
                'required' => false,
            ])
            ->add('free', TextType::class, [
                'help' => 'counter: false, no counter.',
                'counter' => false,
                'required' => false,
            ])
            ->add('save', SubmitType::class)
        ;
    }
}
