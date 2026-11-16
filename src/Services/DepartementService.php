<?php

namespace WebApp\Services;

use WebApp\Attributes\component\Service;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\Repository\DepartementRepository;

#[Service]
class DepartementService
{
    /**
     * @var ?Departement[]
     */
    private ?array $departements = null;


    public function __construct(private DepartementRepository $repository)
    {}


    private function generateDepartements(){
        if($this->departements === null){
            $this->departements = $this->repository->findAll();
        }

        return $this->departements;
    }

    public function getDepartements(): array {
        $resultat = [];
        foreach ($this->generateDepartements() as $departement) {
            $resultat[$departement->nomDepartement] = "{$departement->description}";
        }

        return $resultat;
    }

    public function getAllDepartements(): array {
        return $this->generateDepartements();
    }


}