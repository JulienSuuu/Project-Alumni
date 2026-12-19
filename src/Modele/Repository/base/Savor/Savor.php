<?php

namespace WebApp\Modele\Repository\base\Savor;


use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * @template E of Entity
 */
interface Savor
{

    /**
     * @param E $entity
     * @return bool
     */
    function save(Entity $entity) : bool;
}