<?php

namespace WebApp\Modele\Repository;

use WebApp\Attributes\component\Repository as Attribut;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Diplome;
use WebApp\Modele\Repository\base\Injector\DiplomeInjectorInterface;
use WebApp\Modele\Repository\base\Repository;

/**
 * Dépôt de la table `diplome`,
 * décoré par {@see \WebApp\Modele\Repository\cache\DiplomeCachedRepository}.
 *
 * @extends Repository<Diplome>
 */
#[Attribut]
class DiplomeRepository extends Repository implements DiplomeInjectorInterface
{
    /**
     * @param array<string, mixed> $data
     * @return Diplome
     */
    protected function create(array $data): Entity
    {
        return new Diplome(
            $data['typediplome'],
            $data['description'],
        );
    }

    protected function getEntityName(): string
    {
        return 'diplome';
    }

    protected function getPrimaryKeyName(): string
    {
        return 'typediplome';
    }

    protected function getColumns(): array
    {
        return ['typediplome', 'description'];
    }

    protected function getMutableColumns(): array
    {
        return ['typediplome', 'description'];
    }

    /**
     * @param Diplome $entity
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->type;
    }

    /**
     * @param Diplome $entity
     * @return array<string, mixed>
     */
    protected function formatData(Entity $entity): array
    {
        return [
            'typediplome' => $entity->type,
            'description' => $entity->description,
        ];
    }

    /**
     * @param Diplome $entity
     * @return array<string, mixed>
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            'typediplome' => $entity->type,
            'description' => $entity->description,
        ];
    }
}
