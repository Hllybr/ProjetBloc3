<?php

namespace App\Service;

use App\Entity\Inscription;
use App\Entity\Party;
use App\Entity\User;
use App\Enum\RolesInscription;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Exception\RfcComplianceException;
use Symfony\Component\Mime\Email;
use Twig\Environment;

// Toute inscription passe par ici (API aujourd'hui, site plus tard),
// pour que le mail de confirmation ne soit jamais oublié.
final class InscriptionManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly MailerInterface $mailer,
        private readonly Environment $twig,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function isInscrit(Party $party, User $user): bool
    {
        return $party->getPartyInscriptions()->exists(
            fn (int $key, Inscription $i) => $i->getUser() === $user
        );
    }

    public function inscrire(Party $party, User $user, RolesInscription $role, string $siteUrl): Inscription
    {
        $inscription = (new Inscription())->setUser($user)->setRole($role);
        $party->addPartyInscription($inscription);
        $party->setNombreParticipant($party->getPartyInscriptions()->count());

        $this->em->persist($party);
        $this->em->persist($inscription);
        $this->em->flush();

        $this->sendConfirmation($inscription, $siteUrl);

        return $inscription;
    }

    private function sendConfirmation(Inscription $inscription, string $siteUrl): void
    {
        $party = $inscription->getParty();
        $organisateur = $party->getPartyInscriptions()
            ->findFirst(fn (int $key, Inscription $i) => $i->is_organisteur())
            ?->getUser();

        $html = $this->twig->render('email/inscription_confirmation.html.twig', [
            'inscription' => $inscription,
            'party' => $party,
            'organisateur' => $organisateur,
            // Page de détail du site, créée avec les vues
            'url' => $siteUrl.'/parties/'.$party->getId(),
        ]);

        try {
            $this->mailer->send((new Email())
                ->from('no-reply@appbloc3solo.local')
                ->to($inscription->getUser()->getEmail())
                ->subject('Inscription confirmée : '.$party->getName())
                ->html($html));
        } catch (TransportExceptionInterface|RfcComplianceException $e) {
            // L'inscription reste valide même si le mail ne peut pas partir
            $this->logger->error('Mail de confirmation non envoyé : '.$e->getMessage());
        }
    }
}
