<?php

namespace WebApp\Modele\Repository;

use WebApp\Attributes\component\Repository as Attribut;
use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\base\Injector\DiplomeInjectorInterface;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\cache\DepartementCachedRepository;
use WebApp\Modele\Repository\cache\DiplomeCachedRepository;
use WebApp\Modele\Repository\base\Repository;

/**
 * Dépôt de la table `parcours`,
 * décoré par {@see \WebApp\Modele\Repository\cache\ParcoursCachedRepository}.
 *
 * @extends Repository<Parcours>
 */
#[Attribut]
class ParcoursRepository extends Repository implements ParcoursInjectorInterface
{
    public function __construct(
        #[Inject(DepartementCachedRepository::class)] private DepartementInjectorInterface $departementRepository,
        #[Inject(DiplomeCachedRepository::class)] private DiplomeInjectorInterface $diplomeRepository
    ) {
    }

    /**
     * @param array<string, mixed> $data
     * @return Parcours
     */
    protected function create(array $data): Entity
    {
        return new Parcours(
            $data['nomparcours'],
            $data['nomdepartement'],
            $data['diplomeparcours'],
            $data['description'],
            $this->departementRepository,
            $this->diplomeRepository
        );
    }

    protected function getEntityName(): string
    {
        return 'parcours';
    }

    protected function getPrimaryKeyName(): string
    {
        return 'nomparcours';
    }

    protected function getColumns(): array
    {
        return ['nomparcours', 'nomdepartement', 'diplomeparcours', 'description'];
    }

    protected function getMutableColumns(): array
    {
        return ['nomdepartement', 'diplomeparcours', 'description'];
    }

    /**
     * @param Parcours $entity
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->nomParcours;
    }

    /**
     * @param Parcours $entity
     * @return array<string, mixed>
     */
    protected function formatData(Entity $entity): array
    {
        return [
            'nomparcours' => $entity->nomParcours,
            'nomdepartement' => $entity->nomDepartement,
            'diplomeparcours' => $entity->diplomeParcours,
            'description' => $entity->description,
        ];
    }

    /**
     * @param Parcours $entity
     * @return array<string, mixed>
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            'nomdepartement' => $entity->nomDepartement,
            'diplomeparcours' => $entity->diplomeParcours,
            'description' => $entity->description,
        ];
    }
}
