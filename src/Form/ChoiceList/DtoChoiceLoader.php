<?php

namespace App\Form\ChoiceList;

use App\Sdk\DtoHttpClientInterface;
use Symfony\Component\Form\ChoiceList\Loader\AbstractChoiceLoader;

final class DtoChoiceLoader extends AbstractChoiceLoader
{
    public function __construct(
        private readonly DtoHttpClientInterface $client,
    ) {
    }

    protected function loadChoices(): iterable
    {
        return $this->client->all();
    }

    protected function doLoadChoicesForValues(array $values, ?callable $value): array
    {
        if (null === $value) {
            return parent::doLoadChoicesForValues($values, $value);
        }

        $dtos = [];
        foreach ($this->client->byIds(array_values(array_map('strval', $values))) as $dto) {
            $dtos[(string) $value($dto)] = $dto;
        }

        return array_filter(array_map(fn ($given) => $dtos[$given] ?? null, $values));
    }
}
