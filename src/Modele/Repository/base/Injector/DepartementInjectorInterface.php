<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\Departement;

/**
 * Contrat d'injection spécialisé pour le chargement différé (lazy loading) des départements
 * ({@see Departement}) associés à une entité.
 *
 * @extends FindInjectorInterface<Departement>
 */
interface DepartementInjectorInterface extends FindInjectorInterface
{
}
