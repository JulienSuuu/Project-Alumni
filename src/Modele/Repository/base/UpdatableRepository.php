<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * @template E of Entity
 */
interface UpdatableRepository
{
    /**
     * @param E $entity
     * @return void
     */
    function update(Entity $entity) : void;

}