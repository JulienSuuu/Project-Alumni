<?php

namespace WebApp\Modele\Repository\cache;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\ParcoursRepository;


/**
 * @template-extends CachedRepository<Parcours, ParcoursRepository>
 */
#[Repository]
class ParcoursCachedRepository extends CachedRepository implements ParcoursInjectorInterface
{
    public function __construct(ParcoursRepository $repository)
    {
        parent::__construct($repository);
    }
}