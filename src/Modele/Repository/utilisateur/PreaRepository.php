<?php

namespace WebApp\Modele\Repository\utilisateur;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\AdminPrea;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderPrea;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AArchiverRepository;

/**
 * Repository portant sur l'association prea et utilisateur (Héritage)
 * @template-extends UtilisateurRepository<AdminPrea>
 */
#[Repository]
class PreaRepository extends UtilisateurRepository
{


    public function __construct(private AArchiverRepository $aArchiverRepository)
    {}

    protected function getChildEntityName(): string
    {
        return "prea";
    }

    protected function getChildPrimaryKeyName(): string
    {
        return "idprea";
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

    /**
     * @param AdminPrea $entity
     * @return array
     */
    protected function formatChildData(Entity $entity): array
    {
        return [
            "idprea" => $entity->id,
        ];
    }

    protected function formatMutableChildData(Entity $entity): array
    {
        return [];
    }

    protected function create(array $data): Entity
    {
        return (new BuilderPrea())
            ->setDataFromDb($data)
            ->setToArchiveInjector($this->aArchiverRepository)
            ->build();
    }

    public function supports(Role $role): bool
    {
        return $role === Role::PREA;
    }

    public function toArchive(string $idUtilisateur):bool{
        $toArchive = $this->aArchiverRepository->hasBeenAskedToArchive($idUtilisateur);
        return $toArchive;
    }
}