<?php

namespace App\Dto;

use App\Entity\User;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

// Données acceptées à l'inscription. Le rôle n'y figure pas :
// impossible de se créer un compte admin en l'ajoutant au JSON.
#[UniqueEntity(fields: ['email'], entityClass: User::class, message: 'Cet email est déjà utilisé.')]
final class RegisterRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public readonly string $nom = '',

        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public readonly string $prenom = '',

        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public readonly string $username = '',

        #[Assert\NotBlank]
        #[Assert\Email]
        #[Assert\Length(max: 255)]
        public readonly string $email = '',

        #[Assert\NotBlank]
        #[Assert\Length(min: 8, max: 4096)]
        public readonly string $password = '',

        #[Assert\Url(protocols: ['http', 'https'], requireTld: true)]
        #[Assert\Length(max: 255)]
        public readonly ?string $profile_picture = null,
    ) {
    }
}
