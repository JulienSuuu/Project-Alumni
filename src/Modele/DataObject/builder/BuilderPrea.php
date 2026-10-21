<?php

namespace WebApp\Modele\DataObject\builder;

use WebApp\Modele\DataObject\AdminPrea;
use WebApp\Modele\DataObject\Utilisateur;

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