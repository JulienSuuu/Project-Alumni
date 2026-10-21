<?php

namespace WebApp\Modele\DataObject\builder;

use WebApp\Modele\DataObject\AdminSysteme;
use WebApp\Modele\DataObject\Utilisateur;

/**
 * @template-extends BuilderUtilisateur<AdminSysteme, BuilderAdmin>
 */
class BuilderAdmin extends BuilderUtilisateur
{

    /**
     * @return AdminSysteme
     */
    function build(): Utilisateur
    {
        return new AdminSysteme($this);
    }

    function self(): BuilderUtilisateur
    {
        return $this;
    }
}