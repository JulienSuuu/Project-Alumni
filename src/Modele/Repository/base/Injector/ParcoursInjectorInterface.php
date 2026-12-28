<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\Parcours;

/**
 * Contrat d'injection spécialisé pour le chargement différé (lazy loading) des parcours
 * ({@see Parcours}) associés à une entité.
 *
 * @extends FindInjectorInterface<Parcours>
 */
interface ParcoursInjectorInterface extends FindInjectorInterface
{
}
