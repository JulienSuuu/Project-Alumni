<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\builder;

use WebApp\Modele\DataObject\entity\utilisateur\AdminSysteme;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\Repository\AArchiverRepository;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;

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
        return new AdminSysteme($this,new AArchiverRepository());
    }

    function self(): BuilderUtilisateur
    {
        return $this;
    }
}