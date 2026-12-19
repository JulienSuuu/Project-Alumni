<?php

namespace WebApp\Modele\Repository\cache;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\Diplome;
use WebApp\Modele\Repository\base\Injector\DiplomeInjectorInterface;
use WebApp\Modele\Repository\DiplomeRepository;


/**
 * @template-extends CachedRepository<Diplome, DiplomeRepository>
 */
#[Repository]
class DiplomeCachedRepository extends CachedRepository implements DiplomeInjectorInterface
{
    public function __construct(DiplomeRepository $repository)
    {
        parent::__construct($repository);
    }
}