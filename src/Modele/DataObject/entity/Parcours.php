<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\base\Injector\DiplomeInjectorInterface;

class Parcours implements Entity
{
    private ?Departement $departement = null;
    private ?Diplome $diplome = null;


    public function __construct(
       readonly public string $nomParcours,
       readonly public string $nomDepartement,
       readonly public string $diplomeParcours,
       readonly public string $description,
        private ?DepartementInjectorInterface $depInjector,
        private ?DiplomeInjectorInterface $diplomeInjector
    ){}


    /**
     * @throws \Exception
     */
    public function getDepartement(): ?Departement{
        if($this->departement == null){
            $this->departement = $this->depInjector?->findByPrimaryKey($this->nomDepartement) ?? null;
        }
        return $this->departement;
    }

    /**
     * @throws \Exception
     */
    public function getDiplome(): Diplome{
        if($this->diplome == null){
            $this->diplome = $this->diplomeInjector?->findByPrimaryKey($this->diplomeParcours) ?? null;
        }

        return $this->diplome;
    }

    function getId(): string|int
    {
        return $this->nomParcours;
    }
}