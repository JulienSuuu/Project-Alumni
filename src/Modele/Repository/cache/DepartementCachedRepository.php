<?php

namespace WebApp\Modele\Repository\cache;


use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\DepartementRepository;

/**
 * @template-extends CachedRepository<Departement, DepartementRepository>
 */
#[Repository]
class DepartementCachedRepository extends CachedRepository implements DepartementInjectorInterface
{
    public function __construct(DepartementRepository $repository)
    {
        parent::__construct($repository);
    }
}