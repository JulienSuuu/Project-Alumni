<?php

namespace WebApp\Services;

use WebApp\Attributes\component\Service;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\ParcoursRepository;

#[Service]
class ParcoursService
{
    /**
     * @var ?Parcours[]
     */
    private ?array $parcours = null;

    public function __construct(private ParcoursRepository $repository){}

    /**
     * @return Parcours[]
     */
    private function generateParcours() : array
    {
        if(is_null($this->parcours)){
            $this->parcours = $this->repository->findAll();
        }

        return $this->parcours;
    }

    public function getDiplomesParDepartement() : array {
        $resultat = [];

        foreach ($this->generateParcours() as $elem) {
            $departement = $elem->nomDepartement;
            try {
                $diplome = $elem->getDiplome();
            }catch (\Exception $e){
                continue;
            }
            $resultat[$departement][$diplome->type] = $diplome->description;
        }

        return $resultat;
    }

    public function getParcoursParDiplome() : array {
        $resultat = [];

        foreach ($this->generateParcours() as $elem) {
            $resultat[$elem->diplomeParcours][$elem->nomParcours] = $elem->description;
        }

        return $resultat;
    }

    /**
     * @return Parcours[]
     */
    public function getParcours() : array {
        return $this->generateParcours();
    }

    public function getParcoursById(string $id) : ?Parcours{
        try {
            return $this->repository->findByPrimaryKey($id) ?? null;
        }catch (\Exception $e){
            return null;
        }
    }

    public function getRepository() : ParcoursInjectorInterface {
        return $this->repository;
    }

}