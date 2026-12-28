<?php

namespace WebApp\Modele\Repository;

use WebApp\Attributes\component\Repository as Attribut;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\base\Repository;

/**
 * Dépôt de la table `departement`,
 * décoré par {@see \WebApp\Modele\Repository\cache\DepartementCachedRepository}.
 *
 * @extends Repository<Departement>
 */
#[Attribut]
class DepartementRepository extends Repository implements DepartementInjectorInterface
{
    /**
     * @param array<string, mixed> $data
     * @return Departement
     */
    protected function create(array $data): Entity
    {
        return new Departement(
            $data['nomdepartement'],
            $data['description']
        );
    }

    protected function getEntityName(): string
    {
        return 'departement';
    }

    protected function getPrimaryKeyName(): string
    {
        return 'nomdepartement';
    }

    protected function getColumns(): array
    {
        return [
            'nomdepartement',
            'description',
        ];
    }

    protected function getMutableColumns(): array
    {
        return [
            'nomdepartement',
            'description',
        ];
    }

    /**
     * @param Departement $entity
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->nomDepartement;
    }

    /**
     * @param Departement $entity
     * @return array<string, mixed>
     */
    protected function formatData(Entity $entity): array
    {
        return [
            'nomdepartement' => $entity->nomDepartement,
            'description' => $entity->description,
        ];
    }

    /**
     * @param Departement $entity
     * @return array<string, mixed>
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            'nomdepartement' => $entity->nomDepartement,
            'description' => $entity->description,
        ];
    }
}
