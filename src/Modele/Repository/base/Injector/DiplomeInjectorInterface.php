<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\Diplome;

/**
 * Contrat d'injection spécialisé pour le chargement différé (lazy loading) des diplômes
 * ({@see Diplome}) associés à une entité.
 *
 * @extends FindInjectorInterface<Diplome>
 */
interface DiplomeInjectorInterface extends FindInjectorInterface
{
}
