<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\builder;

use WebApp\Modele\DataObject\entity\utilisateur\AdminPrea;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

/**
 * @template-extends BuilderUtilisateur<AdminPrea, BuilderPrea>
 */
class BuilderPrea extends BuilderUtilisateur
{

    function build(): Utilisateur
    {
        return new AdminPrea($this);
    }

    function self(): BuilderUtilisateur
    {
        return $this;
    }
}