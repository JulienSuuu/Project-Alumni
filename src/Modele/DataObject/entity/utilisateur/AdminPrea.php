<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderPrea;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;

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