<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\base\Repository;

/**
 * Repository portant sur la table departement
 * <p>Peut être injecté via l'interface {@link DepartementInjectorInterface}</p>
 * @template-extends Repository<Departement>
 */
#[\WebApp\Attributes\component\Repository]
class DepartementRepository extends Repository implements DepartementInjectorInterface
{

    /**
     * @param array $data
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
        return "departement";
    }

    protected function getPrimaryKeyName(): string
    {
        return "nomdepartement";
    }

    protected function getColumns(): array
    {
        return [
            "nomdepartement",
            "description"
        ];
    }

    protected function getMutableColumns(): array
    {
        return [
            "nomdepartement",
            "description"
        ];
    }

    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->nomDepartement;
    }

    protected function formatData(Entity $entity): array
    {
        return [
            "nomdepartement" => $entity->nomDepartement,
            "description" => $entity->description
        ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        return [
            "nomdepartement" => $entity->nomDepartement,
            "description" => $entity->description
        ];
    }
}