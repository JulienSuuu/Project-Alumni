<?php

namespace WebApp\Factory\UserFactory\base;

use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;

interface UserFactoryInterface
{
    public function supports(?Role $role): bool;
    public function createFromForm(UserFormInterface $createDtoForm): Utilisateur;
}