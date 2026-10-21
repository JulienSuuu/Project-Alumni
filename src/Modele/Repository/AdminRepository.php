<?php

namespace WebApp\Modele\Repository;

use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\AdminSysteme;
use WebApp\Modele\DataObject\builder\BuilderAdmin;
use WebApp\Modele\DataObject\Entity;

/**
 * @template-extends UtilisateurRepository<AdminSysteme>
 */
class AdminRepository extends UtilisateurRepository
{

    protected function getChildEntityName(): string
    {
        return "administrateur";
    }

    protected function getChildColumns(): array
    {
        return ["idadministrateur"];
    }

    protected function getChildMutableColumns(): array
    {
        return [];
    }

    protected function getJoinCondition(): string
    {
        return "p.id = c.idadministrateur";
    }

    protected function formatChildData(Entity $entity): array
    {
        return [];
    }

    protected function formatMutableChildData(Entity $entity): array
    {
        return [];
    }

    /**
     * @param array $data
     * @return AdminSysteme
     */
    protected function create(array $data): Entity
    {
        return (new BuilderAdmin())
            ->setData($data)
            ->build();

    }
}