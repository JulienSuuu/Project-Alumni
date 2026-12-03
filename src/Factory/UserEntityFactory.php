<?php

namespace WebApp\Factory;

use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;

class UserEntityFactory
{
    /**
     * @param UserCreateFactoryInterface[] $factories
     */
    public function __construct(
        #[InjectArray(UserCreateFactoryInterface::class)] private array $factories
    )
    {
    }

    /**
     * @throws DataNotFoundException
     */
    public function createFromRequest(UserCreateDtoForm $form) : ?Utilisateur {
        foreach ($this->factories as $factory) {
            if ($factory->supports($form->getRole())) {
                return $factory->createFromForm($form);
            }
        }

        throw new DataNotFoundException();
    }

}