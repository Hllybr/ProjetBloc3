<?php

namespace App\Controller\Api;

use App\Dto\PartyRequest;
use App\Entity\Inscription;
use App\Entity\Party;
use App\Entity\User;
use App\Enum\RolesInscription;
use App\Repository\PartyRepository;
use App\Security\Voter\PartyVoter;
use App\Service\InscriptionManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/parties', format: 'json')]
class PartyController extends AbstractController
{
    // Paginé pour l'appli mobile : /api/parties?page=2&limit=10
    #[Route('', name: 'api_party_list', methods: ['GET'])]
    public function list(Request $request, PartyRepository $parties): JsonResponse
    {
        $page = min(1_000_000, max(1, $request->query->getInt('page', 1)));
        $limit = min(50, max(1, $request->query->getInt('limit', 10)));
        $total = $parties->count();
        $items = $parties->findBy([], ['date' => 'ASC', 'id' => 'ASC'], $limit, ($page - 1) * $limit);

        return $this->json([
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => (int) ceil($total / $limit),
            'items' => array_map($this->toArray(...), $items),
        ]);
    }

    #[Route('/{id}', name: 'api_party_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Party $party): JsonResponse
    {
        return $this->json($this->toArray($party, true));
    }

    #[Route('', name: 'api_party_create', methods: ['POST'])]
    public function create(
        #[MapRequestPayload(acceptFormat: 'json')] PartyRequest $data,
        #[CurrentUser] User $user,
        InscriptionManager $inscriptions,
        Request $request,
    ): JsonResponse {
        $party = $data->applyTo(new Party());

        // Enregistre la party et son organisateur en une seule fois
        $inscriptions->inscrire($party, $user, RolesInscription::Organisateur, $request->getSchemeAndHttpHost());

        return $this->json($this->toArray($party, true), Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_party_update', requirements: ['id' => '\d+'], methods: ['PUT'])]
    #[IsGranted(PartyVoter::EDIT, subject: 'party')]
    public function update(
        Party $party,
        #[MapRequestPayload(acceptFormat: 'json')] PartyRequest $data,
        EntityManagerInterface $em,
    ): JsonResponse {
        $data->applyTo($party);
        $em->flush();

        return $this->json($this->toArray($party, true));
    }

    #[Route('/{id}', name: 'api_party_delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    #[IsGranted(PartyVoter::DELETE, subject: 'party')]
    public function delete(Party $party, EntityManagerInterface $em): Response
    {
        // Les inscriptions de la party sont supprimées avec elle (orphanRemoval)
        $em->remove($party);
        $em->flush();

        return new Response(status: Response::HTTP_NO_CONTENT);
    }

    // Choix explicite des champs exposés : jamais de mot de passe
    private function toArray(Party $party, bool $withParticipants = false): array
    {
        // Le contact de la party est son organisateur
        $organisateur = $party->getPartyInscriptions()
            ->findFirst(fn (int $key, Inscription $i) => $i->is_organisteur())
            ?->getUser();

        $data = [
            'id' => $party->getId(),
            'name' => $party->getName(),
            'description' => $party->getDescription(),
            'date' => $party->getDate()->format(\DateTimeInterface::ATOM),
            'latitude' => $party->getLatitude(),
            'longitude' => $party->getLongitude(),
            'nombre_participant' => $party->getNombreParticipant(),
            'contact' => $organisateur ? [
                'nom' => $organisateur->getNom(),
                'prenom' => $organisateur->getPrenom(),
                'email' => $organisateur->getEmail(),
            ] : null,
        ];

        if ($withParticipants) {
            $data['participants'] = $party->getPartyInscriptions()->map(fn (Inscription $i) => [
                'inscription_id' => $i->getId(),
                'user_id' => $i->getUser()->getId(),
                'username' => $i->getUser()->getUsername(),
                'role' => $i->getRole()->value,
            ])->getValues();
        }

        return $data;
    }
}
