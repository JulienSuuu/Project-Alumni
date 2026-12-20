<?php

namespace WebApp\Factory\Enricher;

use WebApp\Attributes\component\Enricher;
use WebApp\Factory\Enricher\base\ProfilEnricherInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;

/**
 * Enrichisseur de profil ajoutant les départements rattachés à l'utilisateur
 * lorsque celui-ci implémente {@see DepartementAwareInterface}.
 *
 * Utilisé lors de l'assemblage du profil de sécurité via {@see \WebApp\Factory\ProfilFactory}.
 */
#[Enricher]
class DepartementProfilEnricher implements ProfilEnricherInterface
{
    /**
     * Renseigne les noms de départements sur le builder de profil si l'utilisateur le supporte.
     *
     * @param UserInterface $user Utilisateur source dont le périmètre départemental est inspecté.
     * @param ProfilBuilder $builder Builder de profil à compléter avant construction.
     */
    public function enrich(UserInterface $user, ProfilBuilder $builder): void
    {
        if ($user instanceof DepartementAwareInterface) {
            $builder->withDepartement($user->getNamedDepartements());
        }
    }
}
