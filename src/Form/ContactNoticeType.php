<?php

namespace App\Form;

use App\Entity\Contact;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ContactNoticeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, [
                'help' => 'Your first and last name.',
                'notice' => 'This name is shown on your public profile.',
            ])
            ->add('email', null, [
                'help' => 'We send the confirmation to this address.',
                'notice' => 'We never share your email address.',
                'notice_attr' => ['class' => 'is-warning'],
            ])
            ->add('phone', PhoneType::class, [
                'help' => 'Choose the country, then type the number.',
                'notice' => 'The number is stored in <strong>E.164</strong> format, like +33699663322.',
                'notice_html' => true,
            ])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Contact::class]);
    }
}
