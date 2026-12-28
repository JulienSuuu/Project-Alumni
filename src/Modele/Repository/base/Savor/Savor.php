<?php

namespace WebApp\Modele\Repository\base\Savor;

use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * Contrat des dépôts capables de persister de nouvelles entités de type `E`.
 *
 * @template E of Entity
 */
interface Savor
{
    /**
     * Enregistre une entité dans le dépôt.
     *
     * @param E $entity Entité à sauvegarder.
     *
     * @return bool `true` si la sauvegarde a réussi, `false` sinon.
     */
    public function save(Entity $entity): bool;
}
