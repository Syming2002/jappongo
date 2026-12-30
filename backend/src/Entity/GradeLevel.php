<?php

namespace App\Entity;

use App\Repository\GradeLevelRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GradeLevelRepository::class)]
class GradeLevel
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: false)]
    private ?string $gradeLevelName = null;

    #[ORM\Column(length: 1, nullable: false)]
    private ?string $gradeLevelShortName = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGradeLevelName(): ?string
    {
        return $this->gradeLevelName;
    }

    public function setGradeLevelName(string $gradeLevelName): static
    {
        $this->gradeLevelName = $gradeLevelName;

        return $this;
    }

    public function getGradeLevelShortName(): ?string
    {
        return $this->gradeLevelShortName;
    }

    public function setGradeLevelShortName(string $gradeLevelShortName): static
    {
        $this->gradeLevelShortName = $gradeLevelShortName;

        return $this;
    }
}
