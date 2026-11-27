<?php

namespace App\Sdk;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsDtoClient extends AutoconfigureTag
{
    public const TAG = 'app.dto_client';

    /**
     * @param class-string $dtoClass The class of the DTOs the client retrieves
     */
    public function __construct(string $dtoClass)
    {
        parent::__construct(self::TAG, ['dto_class' => $dtoClass]);
    }
}
