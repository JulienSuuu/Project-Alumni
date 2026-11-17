<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\Repository\DepartementRepository;

class AdminDepartement extends Utilisateur implements DepartementAwareInterface
{

    private ?Departement $departement = null;
    private string $nomDepartement;

    public function getNomDepartement(): string
    {
        return $this->nomDepartement;
    }

    public function __construct(BuilderDepartement $builder)
    {
        parent::__construct($builder);
        $this->nomDepartement = $builder->getNomDepartement();
    }

    function getDetails(): array
    {
        try {
            $departement = $this->getDepartement();
        }catch (\Exception $e){
            $departement = $this->nomDepartement;
        }
        return [
            "departement" => $departement,
        ];
    }

    /**
     * @throws \Exception
     */
    public function getDepartement(): Departement {
        if($this->departement == null){
            $this->departement = (new DepartementRepository())->findByPrimaryKey($this->nomDepartement);
        }
        return $this->departement;
    }

    public function getNamedDepartements() : array {
        return [$this->nomDepartement];
    }

    public function updateDetails(array $details): Utilisateur
    {
        parent::updateDetails($details);
        $this->nomDepartement = $details['departement'] ?? $this->nomDepartement;

        return $this;
    }

    function hasDepartement(string $departement): bool
    {
        return $this->nomDepartement === $departement;
    }
}