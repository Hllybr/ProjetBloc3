<?php

namespace App\Security\Voter;

use App\Entity\Party;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

// Qui peut modifier ou supprimer une Party ? Un admin, ou son organisateur.
// Utilisé par l'API, et plus tard par les vues Twig avec is_granted().
final class PartyVoter extends Voter
{
    public const EDIT = 'PARTY_EDIT';
    public const DELETE = 'PARTY_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [self::EDIT, self::DELETE], true) && $subject instanceof Party;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        if ($user->is_admin()) {
            return true;
        }

        foreach ($subject->getPartyInscriptions() as $inscription) {
            if ($inscription->getUser() === $user && $inscription->is_organisteur()) {
                return true;
            }
        }

        return false;
    }
}
