<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use App\Enum\RolesUser;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(enumType: RolesUser::class)]
    private RolesUser $role;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $profile_picture = null;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'id_user', orphanRemoval: true)]
    private Collection $user_inscriptions;



    public function __construct()
    {
        $this->user_inscriptions = new ArrayCollection();
    }



    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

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

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getRole(): RolesUser
    {
        return $this->role;
    }

    public function setRole(RolesUser $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getProfilePicture(): ?string
    {
        return $this->profile_picture;
    }

    public function setProfilePicture(?string $profile_picture): static
    {
        $this->profile_picture = $profile_picture;

        return $this;
    }

    public function setId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    /**
     * @return Collection<int, Inscription>
     */
    public function getUserInscriptions(): Collection
    {
        return $this->user_inscriptions;
    }

    public function addUserInscription(Inscription $userInscription): static
    {
        if (!$this->user_inscriptions->contains($userInscription)) {
            $this->user_inscriptions->add($userInscription);
            $userInscription->setIdUser($this);
        }

        return $this;
    }

    public function removeUserInscription(Inscription $userInscription): static
    {
        if ($this->user_inscriptions->removeElement($userInscription)) {
            // set the owning side to null (unless already changed)
            if ($userInscription->getIdUser() === $this) {
                $userInscription->setIdUser(null);
            }
        }

        return $this;
    }

    public function is_admin(): bool
    {
        if ($this->getRole() == RolesUser::Admin) {
            return true;
        }
        return false;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        return $this->is_admin() ? ['ROLE_ADMIN', 'ROLE_USER'] : ['ROLE_USER'];
    }


    #[\Deprecated]
    public function eraseCredentials(): void {}
}
