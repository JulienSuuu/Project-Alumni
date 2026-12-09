<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAdmin;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;

class AdminSysteme extends Utilisateur
{
    public function __construct(BuilderAdmin $builder)
    {parent::__construct($builder);}



    function getDetails(): array
    {
        return [];
    }
}