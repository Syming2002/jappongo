<?php

namespace App\Entity;

use App\Repository\KatakanaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KatakanaRepository::class)]
class Katakana
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 1, nullable: false)]
    private ?string $katakanaCharacter = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false)]
    private ?int $strokeCount = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKatakanaCharacter(): ?string
    {
        return $this->katakanaCharacter;
    }

    public function setKatakanaCharacter(string $katakanaCharacter): static
    {
        $this->katakanaCharacter = $katakanaCharacter;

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
