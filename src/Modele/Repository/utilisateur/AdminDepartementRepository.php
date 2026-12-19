<?php

namespace WebApp\Modele\Repository\utilisateur;

use WebApp\Attributes\component\Repository;
use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AArchiverRepository;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\cache\DepartementCachedRepository;


/**
 * Repository portant sur l'association admindep et utilisateur (Héritage)
 * @template-extends UtilisateurRepository<AdminDepartement>
 */
#[Repository]
class AdminDepartementRepository extends UtilisateurRepository
{
    /**
     * @param DepartementInjectorInterface $departementRepository le repository à injecter pour le département de l'admin
     */
    public function __construct(#[Inject(DepartementCachedRepository::class)]private DepartementInjectorInterface $departementRepository,private AArchiverRepository $aArchiverRepository)
    {}

    protected function getChildEntityName(): string
    {
        return "admindep";
    }

    protected function getChildPrimaryKeyName(): string
    {
        return "idadmindep";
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
            "idadmindep" => $entity->id,
            "departementassocie" => $entity->getNomDepartement()
        ];
    }

    /**
     * @param AdminDepartement $entity
     * @return array
     */
    protected function formatMutableChildData(Entity $entity): array
    {
        return [
            "departementassocie" => $entity->getNomDepartement()
        ];
    }

    protected function create(array $data): Entity
    {
        return new BuilderDepartement()
            ->setDataFromDb($data)
            ->setNomDepartement($data['departementassocie'])
            ->setDepartementInjector($this->departementRepository)
            ->setToArchiveInjector($this->aArchiverRepository)
            ->build();
    }

    public function supports(Role $role): bool
    {
        return $role === Role::Departement;
    }

    public function toArchive(string $idUtilisateur):bool{
        $toArchive = $this->aArchiverRepository->hasBeenAskedToArchive($idUtilisateur);
        return $toArchive;
    }
}