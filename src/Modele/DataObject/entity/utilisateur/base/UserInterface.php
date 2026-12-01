<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\base;

use WebApp\Modele\DataObject\base\RoleAwareInterface;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;

interface UserInterface extends Entity, RoleAwareInterface
{
    function getId() : string;
    function hasEtat(EtatUtilisateur $etatUtilisateur) : bool;
}