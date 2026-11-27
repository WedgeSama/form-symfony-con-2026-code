<?php

namespace App\Tests\Example;

use App\Example\DataDumper;
use PHPUnit\Framework\TestCase;

final class DataDumperTest extends TestCase
{
    public function testNestedNodesAreOpen(): void
    {
        $html = (new DataDumper())->dump(['a' => ['b' => ['c' => ['d' => 1]]]]);

        self::assertStringNotContainsString('sf-dump-compact', $html);
        self::assertStringContainsString('sf-dump-expanded', $html);
    }

    public function testHeaderIsNotRepeatedInDump(): void
    {
        $dumper = new DataDumper();

        self::assertStringNotContainsString('<style', $dumper->dump([1]));
        self::assertStringContainsString('<style', $dumper->header());
    }
}
