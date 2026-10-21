<?php

namespace WebApp\Modele\DataObject;

use WebApp\Modele\Repository\DepartementRepository;

class Parcours implements Entity
{
    private ?Departement $departement = null;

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
}