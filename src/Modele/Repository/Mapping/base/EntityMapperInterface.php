<?php

namespace WebApp\Modele\Repository\Mapping\base;
use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * @template E of Entity
 */
interface EntityMapperInterface
{
    /**
     * @param E $entity
     * @return array<string, mixed>
     */
    public function toDatabase(Entity $entity): array;

    /**
     * @param array<string, mixed> $row
     * @return E
     */
    public function fromDatabase(array $row): Entity;
}