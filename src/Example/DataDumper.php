<?php

namespace App\Example;

use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\HtmlDumper;
use Twig\Attribute\AsTwigFunction;

final class DataDumper
{
    private const DISPLAY_OPTIONS = ['maxDepth' => 100];

    public function dump(mixed $data): string
    {
        $dumper = new HtmlDumper();
        $dumper->setDumpHeader('');
        $dumper->setDisplayOptions(self::DISPLAY_OPTIONS);

        return $dumper->dump((new VarCloner())->cloneVar($data), true);
    }

    #[AsTwigFunction('dump_header', isSafe: ['html'])]
    public function header(): string
    {
        $dumper = new class extends HtmlDumper {
            public function header(): string
            {
                return $this->getDumpHeader();
            }
        };

        $dumper->setDisplayOptions(self::DISPLAY_OPTIONS);

        return $dumper->header();
    }
}
