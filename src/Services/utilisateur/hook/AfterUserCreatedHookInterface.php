<?php

namespace WebApp\Services\utilisateur\hook;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;

interface AfterUserCreatedHookInterface {
    function supports(UserCreateDtoForm $form): bool;
    public function handle(Utilisateur $user, UserCreateDtoForm $form): void;
}