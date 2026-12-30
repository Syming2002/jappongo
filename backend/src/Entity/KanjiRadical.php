<?php

namespace App\Entity;

use App\Repository\KanjiRadicalRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KanjiRadicalRepository::class)]
class KanjiRadical
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 1, nullable: false)]
    private ?string $kanjiRadicalCharacter = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false)]
    private ?int $strokeCount = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKanjiRadicalCharacter(): ?string
    {
        return $this->kanjiRadicalCharacter;
    }

    public function setKanjiRadicalCharacter(string $kanjiRadicalCharacter): static
    {
        $this->kanjiRadicalCharacter = $kanjiRadicalCharacter;

        return $this;
    }

    public function getStrokeCount(): ?int
    {
        return $this->strokeCount;
    }

    public function setStrokeCount(int $strokeCount): static
    {
        $this->strokeCount = $strokeCount;

        return $this;
    }
}
