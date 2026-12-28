<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Override;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 25, nullable: false)]
    private ?string $userLastName = null;

    #[ORM\Column(length: 25, nullable: false)]
    private ?string $userFirstName = null;

    #[ORM\Column(length: 25, nullable: false)]
    private ?string $userName = null;

    #[ORM\Column(length: 100, unique: true, nullable: false)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: false)]
    #[Assert\Length(min: 8)]
    private ?string $password = null;

    #[ORM\Column(nullable: false)]
    private ?\DateTimeImmutable $creationDate = null;

    #[ORM\Column(type: Types::JSON, nullable: false)]
    private array $userRoles = [];

    #[Override]
    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserLastName(): ?string
    {
        return $this->userLastName;
    }

    public function setUserLastName(string $userLastName): static
    {
        $this->userLastName = $userLastName;

        return $this;
    }

    public function getUserFirstName(): ?string
    {
        return $this->userFirstName;
    }

    public function setUserFirstName(string $userFirstName): static
    {
        $this->userFirstName = $userFirstName;

        return $this;
    }

    public function getUserName(): ?string
    {
        return $this->userName;
    }

    public function setUserName(string $userName): static
    {
        $this->userName = $userName;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    #[Override]
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getCreationDate(): ?\DateTimeImmutable
    {
        return $this->creationDate;
    }

    public function setCreationDate(\DateTimeImmutable $creationDate): static
    {
        $this->creationDate = $creationDate;

        return $this;
    }

    #[Override]
    public function getRoles(): array
    {
        return $this->getUserRoles();
    }

    public function getUserRoles(): array
    {
        $userRoles = $this->userRoles;
        $userRoles[] = "ROLE_USER";
        return array_unique($userRoles);
    }

    public function setUserRoles(array $userRoles): static
    {
        $this->userRoles = $userRoles;

        return $this;
    }
}
