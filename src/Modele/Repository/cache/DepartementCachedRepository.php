<?php

namespace WebApp\Modele\Repository\cache;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\DepartementRepository;

/**
 * Décorateur de cache mémoire spécialisé pour les entités {@see Departement},
 * s'appuyant sur {@see DepartementRepository} et exposant le contrat
 * {@see DepartementInjectorInterface}.
 *
 * @extends CachedRepository<Departement, DepartementRepository>
 */
#[Repository]
class DepartementCachedRepository extends CachedRepository implements DepartementInjectorInterface
{
    /**
     * @param DepartementRepository $repository Dépôt décoré.
     */
    public function __construct(DepartementRepository $repository)
    {
        parent::__construct($repository);
    }
}
