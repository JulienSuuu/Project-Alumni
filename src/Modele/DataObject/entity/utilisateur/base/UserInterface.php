<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;

interface UserInterface extends Entity
{
    function getId() : string;

    function getRole() : Role;
    function hasRole(Role $role) : bool;
    function hasEtat(EtatUtilisateur $etatUtilisateur) : bool;
}