<?php

namespace App\Entity;

use App\Repository\KanjiRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KanjiRepository::class)]
class Kanji
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 1, nullable: false)]
    private ?string $kanjiCharacter = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false)]
    private ?int $strokeCount = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKanjiCharacter(): ?string
    {
        return $this->kanjiCharacter;
    }

    public function setKanjiCharacter(string $kanjiCharacter): static
    {
        $this->kanjiCharacter = $kanjiCharacter;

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
