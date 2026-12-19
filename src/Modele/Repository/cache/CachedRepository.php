<?php

declare(strict_types=1);

namespace WebApp\Modele\Repository\cache;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\FindInjectorInterface;
use WebApp\Modele\Repository\base\Repository;
use WebApp\Modele\Repository\base\RepositoryInterface;
use WebApp\Modele\Repository\base\Savor\Savor;
use WebApp\Modele\Repository\base\UpdatableRepository;

/**
 * @template E of Entity
 * @template R of RepositoryInterface
 * @template-implements  RepositoryInterface<E>
 * @template-implements  Savor<E>
 * @template-implements  UpdatableRepository<E>
 * @template-implements  FindInjectorInterface<E>
 */
abstract class CachedRepository implements Savor, UpdatableRepository, FindInjectorInterface, RepositoryInterface
{
    /**
     * @var array<string, E>
     */
    private array $cached = [];

    public function __construct(protected Repository $repository)
    {
    }

    /**
     * @param int|string $id
     * @return E
     * @throws \Exception
     */
    public function findByPrimaryKey(int|string $id): Entity
    {
        $key = (string) $id;

        if (!array_key_exists($key, $this->cached)) {
            $this->cached[$key] = $this->repository->findByPrimaryKey($id);
        }

        return $this->cached[$key];
    }

    /**
     * @param E $entity
     * @return void
     */
    public function delete(Entity $entity): void
    {
        $id = $entity->getId();
        unset($this->cached[(string) $id]);

        $this->repository->delete($entity);
    }

    public function deleteFromPrimaryKey(int|string $key): void
    {
        unset($this->cached[(string) $key]);
        $this->repository->deleteFromPrimaryKey($key);
    }

    /**
     * @return array<int, E>
     */
    public function findAll(): array
    {
        $items = $this->repository->findAll();

        foreach ($items as $item) {
            $id = $item->getId();
            if ($id !== null) {
                $this->cached[(string) $id] = $item;
            }
        }

        return $items;
    }

    /**
     * @param E $entity
     * @return bool
     */
    public function save(Entity $entity): bool
    {
        $saved = $this->repository->save($entity);

        if ($saved) {
            $id = $entity->getId();
            $this->cached[(string) $id] = $entity;
        }

        return $saved;
    }

    /**
     * @param E $entity
     * @return void
     */
    public function update(Entity $entity): void
    {
        $this->repository->update($entity);

        $id = $entity->getId();
        $this->cached[(string)$id] = $entity;
    }

    /**
     * @return array
     */
    public function getCached(): array
    {
        return $this->cached;
    }
}
