<?php

namespace App\Entity;

use App\Repository\OnyomiRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OnyomiRepository::class)]
class Onyomi
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, nullable: false)]
    private ?string $onyomiReading = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOnyomiReading(): ?string
    {
        return $this->onyomiReading;
    }

    public function setOnyomiReading(string $onyomiReading): static
    {
        $this->onyomiReading = $onyomiReading;

        return $this;
    }
}
