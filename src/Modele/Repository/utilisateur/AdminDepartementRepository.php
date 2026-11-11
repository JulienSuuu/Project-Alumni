<?php

namespace WebApp\Modele\Repository\utilisateur;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;


/**
 * @template-extends UtilisateurRepository<AdminDepartement>
 */
#[Repository]
class AdminDepartementRepository extends UtilisateurRepository
{

    protected function getChildEntityName(): string
    {
        return "admindep";
    }

    protected function getChildColumns(): array
    {
        return [
            "idadmindep",
            "departementassocie"
        ];
    }

    protected function getChildMutableColumns(): array
    {
        return [
            "departementassocie"
        ];
    }

    protected function getJoinCondition(): string
    {
        return "p.id = c.idadmindep";
    }

    /**
     * @param AdminDepartement $entity
     * @return array
     */
    protected function formatChildData(Entity $entity): array
    {
        return [
            "departementassocie" => $entity->nomDepartement
        ];
    }

    /**
     * @param AdminDepartement $entity
     * @return array
     */
    protected function formatMutableChildData(Entity $entity): array
    {
        return [
            "departementassocie" => $entity->nomDepartement
        ];
    }

    protected function create(array $data): Entity
    {
        return (new BuilderDepartement())
            ->setData($data)
            ->setNomDepartement($data['departementassocie'])
            ->build();
    }
}