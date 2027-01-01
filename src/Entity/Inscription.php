<?php

namespace App\Entity;

use App\Repository\InscriptionRepository;
use Doctrine\DBAL\Types\Types;
use App\Enum\RolesInscription;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InscriptionRepository::class)]
class Inscription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: RolesInscription::class)]
    private RolesInscription $role;

    #[ORM\ManyToOne(inversedBy: 'user_inscriptions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $id_user = null;

    #[ORM\ManyToOne(inversedBy: 'party_inscriptions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Party $id_party = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getRole(): RolesInscription
    {
        return $this->role;
    }

    public function setRole(RolesInscription $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getIdUser(): ?User
    {
        return $this->id_user;
    }

    public function setIdUser(?User $id_user): static
    {
        $this->id_user = $id_user;

        return $this;
    }

    public function getIdParty(): ?Party
    {
        return $this->id_party;
    }

    public function setIdParty(?Party $id_party): static
    {
        $this->id_party = $id_party;

        return $this;
    }

    public function is_organisteur(): bool
    {
        if ($this->getRole() == RolesInscription::Organisateur) {
            return true;
        }
        return false;
    }
}
