<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\builder;

use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;

/**
 * @template-extends BuilderUtilisateur<AdminDepartement, BuilderDepartement>
 */
class BuilderDepartement extends BuilderUtilisateur
{
    private string $nomDepartement;
    private ?DepartementInjectorInterface $departementInjector = null;

    /**
     * @param string $nomDepartement
     * @return BuilderDepartement
     */
    public function setNomDepartement(string $nomDepartement): BuilderUtilisateur {
        $this->nomDepartement = $nomDepartement;
        return $this->self();
    }

    public function getNomDepartement(): string{
        return $this->nomDepartement;
    }

    public function setDepartementInjector(DepartementInjectorInterface $injector): BuilderUtilisateur {
        $this->departementInjector = $injector;
        return $this->self();
    }

    public function getDepartementInjector(): ?DepartementInjectorInterface {
        return $this->departementInjector;
    }

    function build(): Utilisateur
    {
        return new AdminDepartement($this);
    }

    function self(): BuilderUtilisateur
    {
        return $this;
    }
}