<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;

class AArchiver implements Entity
{

    public function __construct(
        readonly public string $id,
        readonly public bool $demande_archivage,
        private ?AArchiverInjectorInterface $injector=null,
    ) {}

    public function getAArchiver(): bool
    {
        return $this->demande_archivage;
    }

    function getId(): string|int
    {
        return $this->id;
    }
}