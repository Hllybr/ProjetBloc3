<?php

namespace App\Enum;

enum RolesInscription: string
{
    case Joueur = 'joueur';
    case Organisateur = 'organisateur';

    public function label(): string
    {
        return match ($this) {
            self::Joueur => 'Joueur',
            self::Organisateur => 'Organisateur',
        };
    }
}
