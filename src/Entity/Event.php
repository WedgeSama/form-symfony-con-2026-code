<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $title = null;

    #[ORM\Embedded(class: DateTimeWindow::class)]
    #[Assert\Valid]
    private DateTimeWindow $occurAt;

    public function __construct()
    {
        $this->occurAt = new DateTimeWindow();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getOccurAt(): DateTimeWindow
    {
        return $this->occurAt;
    }

    public function setOccurAt(DateTimeWindow $occurAt): static
    {
        $this->occurAt = $occurAt;

        return $this;
    }
}
