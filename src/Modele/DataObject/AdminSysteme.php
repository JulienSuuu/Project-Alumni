<?php

namespace WebApp\Modele\DataObject;

use WebApp\Modele\DataObject\builder\BuilderAdmin;
use WebApp\Modele\DataObject\builder\BuilderUtilisateur;

class AdminSysteme extends Utilisateur
{
    public function __construct(BuilderAdmin $builder)
    {parent::__construct($builder);}



    function getDetails(): array
    {
        return [];
    }
}