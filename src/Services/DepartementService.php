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

    public function getDepartements(): array {
        if (is_null($this->departements)) {
            $this->departements = $this->repository->findAll();
        }

        $resultat = [];
        foreach ($this->departements as $departement) {
            $resultat[$departement->nomDepartement] = "{$departement->description}";
        }

        return $resultat;
    }


}