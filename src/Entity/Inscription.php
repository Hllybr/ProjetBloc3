<?php

namespace App\Entity;

use App\Repository\InscriptionRepository;
use Doctrine\DBAL\Types\Types;
use App\Enum\RolesInscription;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InscriptionRepository::class)]
// Un user ne peut être inscrit qu'une fois à la même party
#[ORM\UniqueConstraint(name: 'uniq_inscription_user_party', columns: ['user_id', 'party_id'])]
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
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'party_inscriptions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Party $party = null;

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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getParty(): ?Party
    {
        return $this->party;
    }

    public function setParty(?Party $party): static
    {
        $this->party = $party;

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
