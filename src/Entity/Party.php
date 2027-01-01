<?php

namespace App\Entity;

use App\Repository\PartyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PartyRepository::class)]
class Party
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Name = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\Column]
    private ?int $nombre_participant = null;

    #[ORM\Column]
    private ?float $longitude = null;

    #[ORM\Column]
    private ?float $latitude = null;

    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(targetEntity: Inscription::class, mappedBy: 'id_party', orphanRemoval: true)]
    private Collection $party_inscriptions;

    public function __construct()
    {
        $this->party_inscriptions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->Name;
    }

    public function setName(string $Name): static
    {
        $this->Name = $Name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getNombreParticipant(): ?int
    {
        return $this->nombre_participant;
    }

    public function setNombreParticipant(int $nombre_participant): static
    {
        $this->nombre_participant = $nombre_participant;

        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(float $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(float $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function setId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return Collection<int, Inscription>
     */
    public function getPartyInscriptions(): Collection
    {
        return $this->party_inscriptions;
    }

    public function addPartyInscription(Inscription $partyInscription): static
    {
        if (!$this->party_inscriptions->contains($partyInscription)) {
            $this->party_inscriptions->add($partyInscription);
            $partyInscription->setIdParty($this);
        }

        return $this;
    }

    public function removePartyInscription(Inscription $partyInscription): static
    {
        if ($this->party_inscriptions->removeElement($partyInscription)) {
            // set the owning side to null (unless already changed)
            if ($partyInscription->getIdParty() === $this) {
                $partyInscription->setIdParty(null);
            }
        }

        return $this;
    }
}
