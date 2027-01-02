<?php

namespace App\Entity;

use App\Repository\YoonKatakanaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: YoonKatakanaRepository::class)]
class YoonKatakana
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 2, nullable: false)]
    private ?string $yoonKatakanaCharacter = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getYoonKatakanaCharacter(): ?string
    {
        return $this->yoonKatakanaCharacter;
    }

    public function setYoonKatakanaCharacter(string $yoonKatakanaCharacter): static
    {
        $this->yoonKatakanaCharacter = $yoonKatakanaCharacter;

        return $this;
    }
}
