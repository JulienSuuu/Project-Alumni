<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Parcours;

/**
 * Injector permettant de récupérer les parcours d'une entité par lazy loading
 * @template-extends FindInjectorInterface<Parcours>
 */
interface ParcoursInjectorInterface extends FindInjectorInterface
{}