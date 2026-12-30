<?php

namespace App\Entity;

use App\Repository\KunyomiRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KunyomiRepository::class)]
class Kunyomi
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, nullable: false)]
    private ?string $kunyomiReading = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKunyomiReading(): ?string
    {
        return $this->kunyomiReading;
    }

    public function setKunyomiReading(string $kunyomiReading): static
    {
        $this->kunyomiReading = $kunyomiReading;

        return $this;
    }
}
