<?php

namespace App\Dto;

use App\Entity\Party;
use Symfony\Component\Validator\Constraints as Assert;

// Données acceptées à la création et à la modification.
// nombre_participant n'y figure pas : il est calculé à partir des inscriptions.
final class PartyRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public readonly string $name = '',

        #[Assert\NotBlank]
        #[Assert\Length(max: 10000)]
        public readonly string $description = '',

        #[Assert\NotBlank]
        #[Assert\DateTime(format: 'Y-m-d\TH:i:s', message: 'Date attendue au format 2027-03-15T20:00:00.')]
        public readonly string $date = '',

        #[Assert\NotNull]
        #[Assert\Range(min: -90, max: 90)]
        public readonly ?float $latitude = null,

        #[Assert\NotNull]
        #[Assert\Range(min: -180, max: 180)]
        public readonly ?float $longitude = null,
    ) {
    }

    public function applyTo(Party $party): Party
    {
        return $party
            ->setName($this->name)
            ->setDescription($this->description)
            ->setDate(new \DateTime($this->date))
            ->setLatitude($this->latitude)
            ->setLongitude($this->longitude);
    }
}
