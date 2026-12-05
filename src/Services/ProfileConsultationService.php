<?php

namespace WebApp\Services;

use Exception;
use InvalidArgumentException;
use WebApp\Attributes\component\Service;
use WebApp\Attributes\Inject;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Factory\ProfilFactory;
use WebApp\Factory\ViewFactory;
use WebApp\Manager\Manager;
use WebApp\Manager\ProfileReadManager;
use WebApp\Modele\DataObject\ValueObject\ConsultationProfilResultat;
use WebApp\Services\utilisateur\UtilisateurService;

#[Service]
class ProfileConsultationService
{
    public function __construct(
        private readonly UtilisateurService $utilisateurService,
        private readonly ProfilFactory $profilFactory,
        #[Inject(ProfileReadManager::class)] private readonly Manager $manager,
        private readonly ViewFactory $vueFactory,
    ) {}

    /**
     * @throws InvalidArgumentException
     * @throws ForbiddenException
     * @throws Exception
     */
    public function consulter(string $targetId, ?string $currentUserId): ConsultationProfilResultat
    {
        if ($targetId === '') {
            throw new InvalidArgumentException("Identifiant d'utilisateur manquant.");
        }

        if ($currentUserId === null || $currentUserId === '') {
            throw new InvalidArgumentException("Utilisateur courant introuvable en session.");
        }

        $utilisateur = $this->utilisateurService->getUtilisateurById($targetId);
        $profil = $this->profilFactory->createFromUser($utilisateur);
        $me = $this->utilisateurService->getUtilisateurById($currentUserId);

        if ($me->hasId($utilisateur->id)) {
            return ConsultationProfilResultat::redirectToSelf();
        }

        if (!$this->manager->execute($me, $profil)) {
            throw new ForbiddenException("Vous n'avez pas les droits d'afficher ce profil");
        }

        [$view,$intermediaire] = $this->vueFactory->createViewForUserProfile($me->getRole(), $utilisateur->getRole());
        return ConsultationProfilResultat::renderView($view, $utilisateur, $intermediaire);
    }

}