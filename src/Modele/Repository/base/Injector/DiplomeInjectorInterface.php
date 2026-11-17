<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\Diplome;

/**
 * Injector permettant de récupérer les départements d'une entité par lazy loading
 * @template-extends FindInjectorInterface<Diplome>
 */
interface DiplomeInjectorInterface extends FindInjectorInterface
{

}