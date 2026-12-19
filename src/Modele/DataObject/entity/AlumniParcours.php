<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;

class AlumniParcours implements Entity
{
    private ?Parcours $parcours = null;

    public function __construct(
        readonly public string $idAlumni,
        readonly public string $nomParcours,
        readonly public ?string $anneeObtention = null,
        private ?ParcoursInjectorInterface $injector = null
    ) {}

    public function getParcours(): ?Parcours
    {
        if ($this->parcours === null) {
            $this->parcours = $this->injector?->findByPrimaryKey($this->nomParcours) ?? null;
        }
        return $this->parcours;
    }

    public function getNamedDepartement(): string {
        return $this->getParcours()->nomDepartement;
    }

    /**
     * @throws \Exception
     */
    public function getDepartement(): ?Departement {
        return $this->getParcours()->getDepartement();
    }

    public function hasDepartement(string $nameDepartement): bool {
        return $this->getParcours()->nomDepartement === $nameDepartement;
    }

    function getId(): string|int
    {
        return $this->idAlumni;
    }
}