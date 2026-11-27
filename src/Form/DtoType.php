<?php

namespace App\Form;

use App\Form\ChoiceList\DtoChoiceLoader;
use App\Sdk\AsDtoClient;
use App\Sdk\DtoHttpClientInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Service\ServiceProviderInterface;

final class DtoType extends AbstractType
{
    /**
     * @param ServiceProviderInterface<DtoHttpClientInterface<object>> $clients The HTTP clients, indexed by DTO class
     */
    public function __construct(
        #[AutowireLocator(AsDtoClient::TAG, indexAttribute: 'dto_class')]
        private readonly ServiceProviderInterface $clients,
    ) {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setRequired('dto_class');
        $resolver->setAllowedTypes('dto_class', 'string');
        $resolver->setNormalizer('dto_class', function (Options $options, string $dtoClass): string {
            if (!$this->clients->has($dtoClass)) {
                throw new InvalidOptionsException(\sprintf(
                    'The SDK has no HTTP client for the DTO class "%s". The DTO classes with a client are: "%s".',
                    $dtoClass,
                    implode('", "', array_keys($this->clients->getProvidedServices())),
                ));
            }

            return $dtoClass;
        });

        $resolver->setDefaults([
            'choice_loader' => fn (Options $options): DtoChoiceLoader => new DtoChoiceLoader(
                $this->clients->get($options['dto_class']),
            ),
            'choice_translation_domain' => false,
        ]);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }
}
