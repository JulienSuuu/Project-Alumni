<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\AdminPrea;
use WebApp\Modele\DataObject\builder\BuilderPrea;
use WebApp\Modele\DataObject\Entity;

/**
 * @template-extends UtilisateurRepository<AdminPrea>
 */
class PreaRepository extends UtilisateurRepository
{

    protected function getChildEntityName(): string
    {
        return "prea";
    }

    protected function getChildColumns(): array
    {
        return ["idprea"];
    }

    protected function getChildMutableColumns(): array
    {
        return [];
    }

    protected function getJoinCondition(): string
    {
        return "p.id = c.idprea";
    }

    protected function formatChildData(Entity $entity): array
    {
        return [];
    }

    protected function formatMutableChildData(Entity $entity): array
    {
        return [];
    }

    protected function create(array $data): Entity
    {
        return (new BuilderPrea())
            ->setData($data)
            ->build();
    }
}