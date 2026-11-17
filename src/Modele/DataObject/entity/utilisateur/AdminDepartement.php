<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;

class AdminDepartement extends Utilisateur implements DepartementAwareInterface
{

    private ?Departement $departement = null;
    readonly public string $nomDepartement;

    private ?DepartementInjectorInterface $departementInjector;


    public function __construct(BuilderDepartement $builder)
    {
        parent::__construct($builder);
        $this->nomDepartement = $builder->getNomDepartement();
        $this->departementInjector = $builder->getDepartementInjector();
    }

    function getDetails(): array
    {
        return [
            "departements" => $this->nomDepartement
        ];
    }

    /**
     * @throws \Exception
     */
    public function getDepartement(): ?Departement {
        if($this->departement == null && !empty($this->nomDepartement)) {
            try {
                $this->departement = $this->departementInjector?->findByPrimaryKey($this->nomDepartement) ?? [];
            }catch (\Exception $e){
            }
        }
        return $this->departement;
    }

    public function getNamedDepartements() : array {
        return [$this->nomDepartement];
    }

    function hasDepartement(string|array $departement): bool
    {
        if(is_string($departement)){
            return $this->nomDepartement === $departement;
        };

        return in_array($this->nomDepartement, $departement);
    }
}