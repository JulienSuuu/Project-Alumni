<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * Contrat d'injection de recherche permettant de charger une entité `E` par sa clé primaire,
 * notamment pour des mécanismes de chargement différé (lazy loading).
 *
 * @template E of Entity
 */
interface FindInjectorInterface
{
    /**
     * Récupère une entité à partir de sa clé primaire.
     *
     * @param int|string $id Identifiant (clé primaire) de l'entité recherchée.
     *
     * @return E
     */
    public function findByPrimaryKey(int|string $id): Entity;
}
