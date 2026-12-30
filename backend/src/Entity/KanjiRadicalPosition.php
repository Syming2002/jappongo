<?php

namespace App\Entity;

use App\Repository\KanjiRadicalPositionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KanjiRadicalPositionRepository::class)]
class KanjiRadicalPosition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, nullable: false)]
    private ?string $kanjiRadicalPositionName = null;

    #[ORM\Column(type: Types::BLOB, nullable: false)]
    private mixed $kanjiRadicalPositionImage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKanjiRadicalPositionName(): ?string
    {
        return $this->kanjiRadicalPositionName;
    }

    public function setKanjiRadicalPositionName(string $kanjiRadicalPositionName): static
    {
        $this->kanjiRadicalPositionName = $kanjiRadicalPositionName;

        return $this;
    }

    public function getKanjiRadicalPositionImage(): mixed
    {
        return $this->kanjiRadicalPositionImage;
    }

    public function setKanjiRadicalPositionImage(mixed $kanjiRadicalPositionImage): static
    {
        $this->kanjiRadicalPositionImage = $kanjiRadicalPositionImage;

        return $this;
    }
}
