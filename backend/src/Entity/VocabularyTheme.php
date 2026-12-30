<?php

namespace App\Entity;

use App\Repository\VocabularyThemeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VocabularyThemeRepository::class)]
class VocabularyTheme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 25, nullable: false)]
    private ?string $vocabularyThemeName = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVocabularyThemeName(): ?string
    {
        return $this->vocabularyThemeName;
    }

    public function setVocabularyThemeName(string $vocabularyThemeName): static
    {
        $this->vocabularyThemeName = $vocabularyThemeName;

        return $this;
    }
}
