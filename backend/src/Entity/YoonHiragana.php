<?php

namespace App\Entity;

use App\Repository\YoonHiraganaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: YoonHiraganaRepository::class)]
class YoonHiragana
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 2, nullable: false)]
    private ?string $yoonHiraganaCharacter = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getYoonHiraganaCharacter(): ?string
    {
        return $this->yoonHiraganaCharacter;
    }

    public function setYoonHiraganaCharacter(string $yoonHiraganaCharacter): static
    {
        $this->yoonHiraganaCharacter = $yoonHiraganaCharacter;

        return $this;
    }
}
