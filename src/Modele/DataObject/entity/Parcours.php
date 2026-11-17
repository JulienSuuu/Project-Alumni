<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\DepartementRepository;
use WebApp\Modele\Repository\DiplomeRepository;

class Parcours implements Entity
{
    private ?Departement $departement = null;
    private ?Diplome $diplome = null;

    public function __construct(
       readonly public string $nomParcours,
       readonly public string $nomDepartement,
       readonly public string $diplomeParcours,
       readonly public string $description
    ){}


    /**
     * @throws \Exception
     */
    public function getDepartement(): Departement{
        if($this->departement == null){
            $this->departement = (new DepartementRepository())->findByPrimaryKey($this->nomDepartement);
        }
        return $this->departement;
    }

    /**
     * @throws \Exception
     */
    public function getDiplome(): Diplome{
        if($this->diplome == null){
            $this->diplome = (new DiplomeRepository())->findByPrimaryKey($this->diplomeParcours);
        }

        return $this->diplome;
    }
}