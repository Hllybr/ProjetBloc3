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
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
// "user" est un mot réservé dans certaines bases (PostgreSQL)
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[Groups(['user:read'])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['user:read'])]
    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[Groups(['user:read'])]
    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[Groups(['user:read'])]
    #[ORM\Column(length: 255)]
    private ?string $username = null;

    #[Groups(['user:read'])]
    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[Groups(['user:read'])]
    #[ORM\Column(enumType: RolesUser::class)]
    private RolesUser $role;

    #[Groups(['user:read'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $profile_picture = null;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'user', orphanRemoval: true)]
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
            $userInscription->setUser($this);
        }

        return $this;
    }

    public function removeUserInscription(Inscription $userInscription): static
    {
        if ($this->user_inscriptions->removeElement($userInscription)) {
            // set the owning side to null (unless already changed)
            if ($userInscription->getUser() === $this) {
                $userInscription->setUser(null);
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

    // Identifiant utilisé pour la connexion et stocké dans le JWT
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    // Rôles au format attendu par la sécurité Symfony
    public function getRoles(): array
    {
        return $this->is_admin() ? ['ROLE_ADMIN', 'ROLE_USER'] : ['ROLE_USER'];
    }

    // Obsolète, mais encore exigée par l'interface en Symfony 7.4
    #[\Deprecated]
    public function eraseCredentials(): void
    {
    }
}
