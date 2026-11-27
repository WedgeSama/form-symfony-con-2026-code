<?php

namespace App\Tests\Form;

use App\Dto\ColorBlock;
use App\Dto\TextBlock;
use App\Form\BlockEntryTypeProvider;
use PHPUnit\Framework\TestCase;

final class BlockEntryTypeProviderTest extends TestCase
{
    public function testNameFromTheClassOfTheBlock(): void
    {
        $provider = new BlockEntryTypeProvider();

        self::assertSame('text', $provider->forModelData(new TextBlock()));
        self::assertSame('color', $provider->forModelData(new ColorBlock()));
    }

    public function testUnknownBlockIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('"stdClass" is not a known block.');

        (new BlockEntryTypeProvider())->forModelData(new \stdClass());
    }

    public function testNameFromTheSubmittedData(): void
    {
        $provider = new BlockEntryTypeProvider();

        self::assertSame('color', $provider->forSubmittedData(['type' => 'color', 'color' => '#ff0000']));
        self::assertSame('', $provider->forSubmittedData(['color' => '#ff0000']));
        self::assertSame('', $provider->forSubmittedData('not an array'));
    }
}
