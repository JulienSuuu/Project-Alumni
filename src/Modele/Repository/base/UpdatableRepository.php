<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * Contrat des dépôts permettant la mise à jour d'entités existantes de type `E`.
 *
 * @template E of Entity
 */
interface UpdatableRepository
{
    /**
     * Persiste les modifications d'une entité existante.
     *
     * @param E $entity Entité contenant les nouvelles valeurs.
     *
     * @return void
     */
    public function update(Entity $entity): void;
}
