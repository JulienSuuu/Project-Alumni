<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\Departement;

/**
 * Injector permettant de récupèrer les département d'une entité par lazy loading
 * @template-extends FindInjectorInterface<Departement>
 */
interface DepartementInjectorInterface extends FindInjectorInterface
{

}