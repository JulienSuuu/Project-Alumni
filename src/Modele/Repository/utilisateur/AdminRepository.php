<?php

namespace WebApp\Modele\Repository\utilisateur;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\AdminSysteme;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAdmin;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Repository portant sur l'association administrateur et utilisateur (Héritage)
 * @template-extends UtilisateurRepository<AdminSysteme>
 */
#[Repository]
class AdminRepository extends UtilisateurRepository
{

    protected function getChildEntityName(): string
    {
        return "administrateur";
    }

    protected function getChildPrimaryKeyName(): string
    {
        return "idadministrateur";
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

    /**
     * @param AdminSysteme $entity
     * @return array
     */
    protected function formatChildData(Entity $entity): array
    {
        return [
            "idadministrateur" => $entity->id
        ];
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
            ->setDataFromDb($data)
            ->build();

    }

    public function supports(Role $role): bool
    {
        return $role === Role::AdminSystem;
    }

    /*
     *Il est impossible d'archiver un administrateur
     */
    public function toArchive(string $idUtilisateur):bool{
        return false;
    }
}