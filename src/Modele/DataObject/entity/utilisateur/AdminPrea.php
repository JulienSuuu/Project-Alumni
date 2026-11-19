<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderPrea;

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