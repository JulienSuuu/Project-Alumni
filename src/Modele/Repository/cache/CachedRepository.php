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
 * Décorateur de cache en mémoire (par requête) pour un dépôt d'entités {@see Entity}.
 *
 * Intercepte les lectures par clé primaire pour éviter les requêtes répétées,
 * alimente le cache lors de `findAll()` et maintient la cohérence lors des
 * opérations d'écriture (`save`, `update`, `delete`, `deleteFromPrimaryKey`).
 *
 * @template E of Entity
 * @template R of RepositoryInterface
 * @implements RepositoryInterface<E>
 * @implements Savor<E>
 * @implements UpdatableRepository<E>
 * @implements FindInjectorInterface<E>
 */
abstract class CachedRepository implements Savor, UpdatableRepository, FindInjectorInterface, RepositoryInterface
{
    /**
     * Registre des entités mises en mémoire, indexé par clé primaire sérialisée.
     *
     * @var array<string, E>
     */
    protected array $cached = [];

    /**
     * @param Repository<E> $repository Dépôt sous-jacent décoré.
     */
    public function __construct(protected Repository $repository)
    {
    }

    /**
     * Récupère une entité par sa clé primaire en consultant d'abord le cache mémoire.
     *
     * @param int|string $id Identifiant primaire de l'entité.
     *
     * @return E
     *
     * @throws \Exception Si le dépôt sous-jacent échoue lors de la récupération.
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
     * Supprime une entité du dépôt et invalide son entrée dans le cache.
     *
     * @param E $entity Entité à supprimer.
     *
     * @return void
     */
    public function delete(Entity $entity): void
    {
        $this->deleteFromPrimaryKey($entity->getId());
    }

    /**
     * Supprime une entité à partir de sa clé primaire et invalide son entrée dans le cache.
     *
     * @param int|string $key Clé primaire de l'entité à supprimer.
     *
     * @return void
     */
    public function deleteFromPrimaryKey(int|string $key): void
    {
        unset($this->cached[(string) $key]);
        $this->repository->deleteFromPrimaryKey($key);
    }

    /**
     * Récupère toutes les entités depuis le dépôt et met à jour le cache pour celles ayant un ID.
     *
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
     * Persiste une entité et met à jour le cache en cas de succès.
     *
     * @param E $entity Entité à sauvegarder.
     *
     * @return bool `true` si la sauvegarde a réussi, `false` sinon.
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
     * Met à jour une entité dans le dépôt puis l'entrée correspondante du cache.
     *
     * @param E $entity Entité mise à jour.
     *
     * @return void
     */
    public function update(Entity $entity): void
    {
        $this->repository->update($entity);

        $id = $entity->getId();
        $this->cached[(string) $id] = $entity;
    }

    /**
     * Retourne l'ensemble des entités actuellement présentes dans le cache.
     *
     * @return array<string, E>
     */
    public function getCached(): array
    {
        return $this->cached;
    }
}
