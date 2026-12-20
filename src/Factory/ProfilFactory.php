<?php

namespace WebApp\Factory;

use WebApp\Attributes\InjectArray;
use WebApp\Factory\Enricher\base\ProfilEnricherInterface;
use WebApp\Loader\ServiceLoader;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;

/**
 * Factory chargée de construire un {@see ProfilInterface} à partir d'un utilisateur.
 *
 * Initialise un {@see ProfilBuilder} avec l'identifiant et le rôle de l'utilisateur,
 * puis applique séquentiellement chaque {@see ProfilEnricherInterface} injecté par
 * {@see ServiceLoader}.
 */
class ProfilFactory
{
    /**
     * @param list<ProfilEnricherInterface> $enricher Enrichisseurs de profil injectés automatiquement par {@see ServiceLoader}.
     */
    public function __construct(
        #[InjectArray(ProfilEnricherInterface::class)]
        private array $enricher
    ) {}

    /**
     * Construit et enrichit le profil de sécurité correspondant à l'utilisateur donné.
     *
     * L'enrichissement s'exécute dans l'ordre d'injection : chaque enrichisseur peut
     * muter ou compléter l'état du builder avant l'appel à `build()`.
     *
     * @param UserInterface $user Utilisateur source servant à initialiser et hydrater le profil.
     *
     * @return ProfilInterface Profil construit et prêt à être utilisé par la couche sécurité.
     */
    public function createFromUser(UserInterface $user): ProfilInterface
    {
        $builder = new ProfilBuilder($user->getId(), $user->getRole());

        foreach ($this->enricher as $enricher) {
            $enricher->enrich($user, $builder);
        }

        return $builder->build();
    }
}
