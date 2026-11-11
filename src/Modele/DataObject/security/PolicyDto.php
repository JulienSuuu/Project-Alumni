<?php

namespace WebApp\Modele\DataObject\security;

use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\PolicyAccess;

interface PolicyDto
{

    static function createFromUser(UserInterface $user): PolicyDto;
}