<?php

namespace App\Controller\Api;

use App\Entity\Party;
use App\Entity\User;
use App\Enum\RolesInscription;
use App\Service\InscriptionManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

// Liste, modification et désinscription viendront ensuite
#[Route('/api', format: 'json')]
class InscriptionController extends AbstractController
{
    // L'utilisateur connecté rejoint une party, toujours comme joueur
    #[Route('/parties/{id}/inscriptions', name: 'api_inscription_create', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function create(
        Party $party,
        #[CurrentUser] User $user,
        InscriptionManager $inscriptions,
        Request $request,
    ): JsonResponse {
        if ($inscriptions->isInscrit($party, $user)) {
            return $this->json(
                ['code' => Response::HTTP_CONFLICT, 'message' => 'Tu es déjà inscrit à cette party.'],
                Response::HTTP_CONFLICT,
            );
        }

        $inscription = $inscriptions->inscrire($party, $user, RolesInscription::Joueur, $request->getSchemeAndHttpHost());

        return $this->json([
            'id' => $inscription->getId(),
            'party_id' => $party->getId(),
            'user_id' => $user->getId(),
            'role' => $inscription->getRole()->value,
        ], Response::HTTP_CREATED);
    }
}
