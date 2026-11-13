<?php

namespace WebApp\Manager;

use WebApp\Attributes\InjectArray;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;

class ProfilUpdateManager extends AbstractManager
{

    public function __construct(
        #[InjectArray(ProfileUpdateRuleInterface::class)] array $rules
    )
    {
        parent::__construct($rules);
    }

    public function executeHandler(UserInterface $user, DataObjectInterface $dto): void
    {
    }
}