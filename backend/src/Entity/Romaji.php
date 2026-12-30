<?php

namespace App\Entity;

use App\Repository\RomajiRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RomajiRepository::class)]
class Romaji
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 3, nullable: false)]
    private ?string $romajiCharacter = null;

    #[ORM\Column(length: 3, nullable: false)]
    private ?string $romajiCharacterKunrei = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRomajiCharacter(): ?string
    {
        return $this->romajiCharacter;
    }

    public function setRomajiCharacter(string $romajiCharacter): static
    {
        $this->romajiCharacter = $romajiCharacter;

        return $this;
    }

    public function getRomajiCharacterKunrei(): ?string
    {
        return $this->romajiCharacterKunrei;
    }

    public function setRomajiCharacterKunrei(string $romajiCharacterKunrei): static
    {
        $this->romajiCharacterKunrei = $romajiCharacterKunrei;

        return $this;
    }
}
