<?php

namespace App\Twig;

use Symfony\Bridge\Twig\Node\SearchAndRenderBlockNode;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class FormNoticeExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('form_notice', null, ['node_class' => SearchAndRenderBlockNode::class, 'is_safe' => ['html']]),
        ];
    }
}
