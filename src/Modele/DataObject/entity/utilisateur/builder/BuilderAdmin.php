<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\builder;

use WebApp\Modele\DataObject\entity\utilisateur\AdminSysteme;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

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