<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * @template E of Entity
 */
interface FindInjectorInterface
{
    /**
     * @param int|string $id
     * @return E
     */
    public function findByPrimaryKey(int|string $id): Entity;
}