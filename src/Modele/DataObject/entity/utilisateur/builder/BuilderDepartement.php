<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\builder;

use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

/**
 * @template-extends BuilderUtilisateur<AdminDepartement, BuilderDepartement>
 */
class BuilderDepartement extends BuilderUtilisateur
{
    private string $nomDepartement;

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

    function build(): Utilisateur
    {
        return new AdminDepartement($this);
    }

    function self(): BuilderUtilisateur
    {
        return $this;
    }
}