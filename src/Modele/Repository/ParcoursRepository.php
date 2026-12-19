<?php

namespace WebApp\Modele\Repository;

use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\base\Injector\DiplomeInjectorInterface;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\base\Repository;
use WebApp\Modele\Repository\cache\DepartementCachedRepository;
use WebApp\Modele\Repository\cache\DiplomeCachedRepository;

/**
 * Repository portant sur la table parcours
 * <p>Peut être injecté via l'interface {@link ParcoursInjectorInterface}</p>
 * @template-extends Repository<Parcours>
 */
#[\WebApp\Attributes\component\Repository]
class ParcoursRepository extends Repository implements ParcoursInjectorInterface
{

    public function __construct(
        #[Inject(DepartementCachedRepository::class)] private DepartementInjectorInterface $departementRepository,
        #[Inject(DiplomeCachedRepository::class)]private DiplomeInjectorInterface $diplomeRepository)
    {
    }


    /**
     * @param array $data
     * @return Parcours
     */
    protected function create(array $data): Entity
    {
        return new Parcours(
            $data["nomparcours"],
            $data["nomdepartement"],
            $data["diplomeparcours"],
            $data["description"],
            $this->departementRepository,
            $this->diplomeRepository
        );
    }

    protected function getEntityName(): string
    {
        return "parcours";
    }

    protected function getPrimaryKeyName(): string
    {
        return "nomparcours";
    }

    protected function getColumns(): array
    {
        return ["nomparcours", "nomdepartement", "diplomeparcours", "description" ];
    }

    protected function getMutableColumns(): array
    {
        return ["nomdepartement", "diplomeparcours", "diplomeparcours", "description"];
    }

    /**
     * @param Parcours $entity
     * @return int|string
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->nomParcours;
    }

    /**
     * @param Parcours $entity
     * @return array
     */
    protected function formatData(Entity $entity): array
    {
        return [
            "nomparcours" => $entity->nomParcours,
            "nomdepartement" => $entity->nomDepartement,
            "diplomeparcours" => $entity->diplomeParcours,
            "description" => $entity->description
        ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        return [
            "nomdepartement" => $entity->nomDepartement,
            "diplomeparcours" => $entity->diplomeParcours,
            "description" => $entity->description
        ];
    }
}