<?php

namespace App\Entity;

use App\Repository\VocabularyRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VocabularyRepository::class)]
class Vocabulary
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 25, nullable: false)]
    private ?string $japaneseWord = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getJapaneseWord(): ?string
    {
        return $this->japaneseWord;
    }

    public function setJapaneseWord(string $japaneseWord): static
    {
        $this->japaneseWord = $japaneseWord;

        return $this;
    }
}
