<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\FindInjectorInterface;
use WebApp\Modele\Repository\base\Savor\Savor;

/**
 * @template E of Entity
 * @template-extends Savor<E>
 * @template-extends UpdatableRepository<E>
 * @template-extends FindInjectorInterface<E>
 */
interface RepositoryInterface extends Savor, UpdatableRepository, FindInjectorInterface
{
    /**
     * @param E $entity
     * @return mixed
     */
    function delete(Entity $entity);

    /**
     * @param int|string $key
     * @return mixed
     */
    function deleteFromPrimaryKey(int|string $key);

    /**
     * @return E[]
     */
    function findAll() : array;



}