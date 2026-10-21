<?php

namespace WebApp\Modele\DataObject;

use WebApp\Modele\DataObject\builder\BuilderPrea;
use WebApp\Modele\DataObject\builder\BuilderUtilisateur;

class AdminPrea extends Utilisateur
{

    public function __construct(BuilderPrea $builder)
    {
        parent::__construct($builder);
    }


    function getDetails(): array
    {
        return [];
    }
}