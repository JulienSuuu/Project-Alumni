<?php

namespace WebApp\Modele\Repository\cache;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\Diplome;
use WebApp\Modele\Repository\base\Injector\DiplomeInjectorInterface;
use WebApp\Modele\Repository\DiplomeRepository;

/**
 * Décorateur de cache mémoire spécialisé pour les entités {@see Diplome},
 * s'appuyant sur {@see DiplomeRepository} et exposant le contrat
 * {@see DiplomeInjectorInterface}.
 *
 * @extends CachedRepository<Diplome, DiplomeRepository>
 */
#[Repository]
class DiplomeCachedRepository extends CachedRepository implements DiplomeInjectorInterface
{
    /**
     * @param DiplomeRepository $repository Dépôt décoré.
     */
    public function __construct(DiplomeRepository $repository)
    {
        parent::__construct($repository);
    }
}
