<?php

namespace App\Entity;

use App\Repository\HiraganaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HiraganaRepository::class)]
class Hiragana
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 1, nullable: false)]
    private ?string $hiraganaCharacter = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false)]
    private ?int $strokeCount = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHiraganaCharacter(): ?string
    {
        return $this->hiraganaCharacter;
    }

    public function setHiraganaCharacter(string $hiraganaCharacter): static
    {
        $this->hiraganaCharacter = $hiraganaCharacter;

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
