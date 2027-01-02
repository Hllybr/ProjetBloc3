<?php

namespace App\EventListener;

use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTNotFoundEvent;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

// Gestion centralisée des erreurs de l'API, au format :
// { "code": 422, "message": "...", "errors": { "champ": ["..."] } }
final class ApiExceptionListener
{
    public function __construct(
        #[Autowire('%kernel.debug%')]
        private readonly bool $debug,
    ) {
    }

    // Priorité -10 : passe après la sécurité (qui transforme un refus d'accès en 403)
    // et après l'écriture de l'erreur dans les logs
    #[AsEventListener(priority: -10)]
    public function onException(ExceptionEvent $event): void
    {
        // Le site Twig garde ses pages d'erreur HTML
        if (!str_starts_with($event->getRequest()->getPathInfo(), '/api')) {
            return;
        }

        $exception = $event->getThrowable();
        $headers = [];

        if ($exception instanceof HttpExceptionInterface) {
            $status = $exception->getStatusCode();
            $headers = $exception->getHeaders();
        } elseif ($exception instanceof UniqueConstraintViolationException) {
            $status = 409;
        } elseif (!$this->debug) {
            $status = 500; // aucun détail technique n'est montré au client
        } else {
            return; // en dev, on garde le détail de Symfony pour déboguer
        }

        $data = [
            'code' => $status,
            'message' => match ($status) {
                400 => 'Requête invalide : envoie un JSON correct avec les champs attendus.',
                403 => 'Accès refusé.',
                404 => 'Ressource introuvable.',
                405 => 'Méthode non autorisée pour cette route.',
                409 => 'Cette donnée existe déjà.',
                415 => 'Le corps de la requête doit être en JSON.',
                422 => 'Données invalides.',
                default => 'Une erreur est survenue.',
            },
        ];

        // Erreurs de validation : le détail champ par champ
        $previous = $exception->getPrevious();
        if ($previous instanceof ValidationFailedException) {
            foreach ($previous->getViolations() as $violation) {
                $data['errors'][$violation->getPropertyPath()][] = $violation->getMessage();
            }
        }

        $event->setResponse(new JsonResponse($data, $status, $headers));
    }

    // Requête sans token : Lexik ne traduit pas ce message
    #[AsEventListener(event: 'lexik_jwt_authentication.on_jwt_not_found')]
    public function onMissingToken(JWTNotFoundEvent $event): void
    {
        $event->setResponse(new JsonResponse(
            ['code' => 401, 'message' => 'Token manquant : connecte-toi.'],
            401,
            ['WWW-Authenticate' => 'Bearer'],
        ));
    }
}
