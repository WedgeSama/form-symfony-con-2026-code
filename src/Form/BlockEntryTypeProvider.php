<?php

namespace App\Form;

use App\Dto\Block;
use App\Dto\ColorBlock;
use App\Dto\TextBlock;
use Symfony\Component\Form\EntryTypeProviderInterface;

final class BlockEntryTypeProvider implements EntryTypeProviderInterface
{
    public const TEXT = 'text';
    public const COLOR = 'color';

    public function forModelData(mixed $data): string
    {
        return match (true) {
            $data instanceof TextBlock => self::TEXT,
            $data instanceof ColorBlock => self::COLOR,
            default => throw new \InvalidArgumentException(\sprintf('"%s" is not a known block.', get_debug_type($data))),
        };
    }

    public function forSubmittedData(mixed $data): string
    {
        return \is_array($data) ? (string) ($data['type'] ?? '') : '';
    }
}
