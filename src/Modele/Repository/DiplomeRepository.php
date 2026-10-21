<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\Diplome;
use WebApp\Modele\DataObject\Entity;


/**
 * @template-extends Repository<Diplome>
 */
class DiplomeRepository extends Repository
{


    /**
     * @param array $data
     * @return Diplome
     */
    protected function create(array $data): Entity
    {
        return new Diplome(
            $data["typediplome"],
            $data["description"],
        );
    }

    protected function getEntityName(): string
    {
        return "diplome";
    }

    protected function getPrimaryKeyName(): string
    {
        return "typediplome";
    }

    protected function getColumns(): array
    {
        return ["typediplome", "description"];
    }

    protected function getMutableColumns(): array
    {
        return ["typediplome", "description"];
    }

    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->type;
    }

    protected function formatData(Entity $entity): array
    {
        return [
            "typediplome" => $entity->type,
            "description" => $entity->description,
        ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        return [
            "typediplome" => $entity->type,
            "description" => $entity->description,
        ];
    }
}