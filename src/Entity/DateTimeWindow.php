<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Embeddable]
class DateTimeWindow
{
    #[ORM\Column]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $start = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\GreaterThan(propertyPath: 'start', message: 'The end must be after the start.')]
    private ?\DateTimeImmutable $end = null;

    public function getStart(): ?\DateTimeImmutable
    {
        return $this->start;
    }

    public function setStart(?\DateTimeImmutable $start): static
    {
        $this->start = $start;

        return $this;
    }

    public function getEnd(): ?\DateTimeImmutable
    {
        return $this->end;
    }

    public function setEnd(?\DateTimeImmutable $end): static
    {
        $this->end = $end;

        return $this;
    }
}
