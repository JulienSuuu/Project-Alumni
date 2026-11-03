<?php

namespace WebApp\Services;

use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\Repository\ParcoursRepository;

class ParcoursService
{
    private static ?ParcoursService $instance = null;
    private ParcoursRepository $repository;
    /**
     * @var ?Parcours[]
     */
    private ?array $parcours = null;

    public function __construct(){
        $this->repository = new ParcoursRepository();
    }

    public static function getInstance() : ParcoursService {
        if(is_null(self::$instance)){
            self::$instance = new ParcoursService();
        }

        return self::$instance;
    }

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

    public static function getDiplomesParDepartement() : array {
        $resultat = [];

        foreach (self::getInstance()->generateParcours() as $elem) {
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

    public static function getParcoursParDiplome() : array {
        $resultat = [];

        foreach (self::getInstance()->generateParcours() as $elem) {
            $resultat[$elem->diplomeParcours][$elem->nomParcours] = $elem->description;
        }

        return $resultat;
    }

}