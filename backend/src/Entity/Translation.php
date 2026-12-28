<?php

namespace App\Entity;

use App\Repository\TranslationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TranslationRepository::class)]
class Translation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: false)]
    private ?string $translationWord = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTranslationWord(): ?string
    {
        return $this->translationWord;
    }

    public function setTranslationWord(string $translationWord): static
    {
        $this->translationWord = $translationWord;

        return $this;
    }
}
