<?php

namespace WebApp\Modele\Repository\cache;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\ParcoursRepository;

/**
 * Décorateur de cache mémoire spécialisé pour les entités {@see Parcours},
 * s'appuyant sur {@see ParcoursRepository} et exposant le contrat
 * {@see ParcoursInjectorInterface}.
 *
 * @extends CachedRepository<Parcours, ParcoursRepository>
 */
#[Repository]
class ParcoursCachedRepository extends CachedRepository implements ParcoursInjectorInterface
{
    /**
     * @param ParcoursRepository $repository Dépôt décoré.
     */
    public function __construct(ParcoursRepository $repository)
    {
        parent::__construct($repository);
    }
}
