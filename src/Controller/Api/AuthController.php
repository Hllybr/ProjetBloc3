<?php

namespace App\Controller\Api;

use App\Dto\RegisterRequest;
use App\Entity\User;
use App\Enum\RolesUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

// _format json : les erreurs sont aussi renvoyées en JSON
#[Route('/api', format: 'json')]
class AuthController extends AbstractController
{
    #[Route('/register', name: 'api_register', methods: ['POST'])]
    public function register(
        #[MapRequestPayload(acceptFormat: 'json')] RegisterRequest $data,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em,
    ): JsonResponse {
        $user = (new User())
            ->setNom($data->nom)
            ->setPrenom($data->prenom)
            ->setUsername($data->username)
            ->setEmail($data->email)
            ->setProfilePicture($data->profile_picture)
            ->setRole(RolesUser::User);

        // Le mot de passe n'est jamais enregistré en clair
        $user->setPassword($hasher->hashPassword($user, $data->password));

        $em->persist($user);
        $em->flush();

        return $this->json($user, Response::HTTP_CREATED, context: ['groups' => 'user:read']);
    }

    // La connexion est traitée par json_login (security.yaml), qui renvoie le JWT.
    // Cette méthode n'est exécutée que si la requête n'est pas prise en charge.
    #[Route('/login', name: 'api_login', methods: ['POST'])]
    public function login(): JsonResponse
    {
        return $this->json(['message' => 'Envoie email et password en JSON.'], Response::HTTP_BAD_REQUEST);
    }

    #[Route('/me', name: 'api_me', methods: ['GET'])]
    public function me(#[CurrentUser] User $user): JsonResponse
    {
        return $this->json($user, context: ['groups' => 'user:read']);
    }
}
