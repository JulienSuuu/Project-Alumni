<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\ParcoursRepository;

class AlumniParcours implements Entity
{
    private ?Parcours $parcours = null;

    public function __construct(
        readonly public string $idAlumni,
        readonly public string $nomParcours,
        readonly public ?string $anneeObtention = null
    ) {}

    public function getParcours(): Parcours
    {
        if ($this->parcours === null) {
            $this->parcours = (new ParcoursRepository())->findByPrimaryKey($this->nomParcours);
        }
        return $this->parcours;
    }
}