<?php

namespace WebApp\Services\utilisateur\workflow;

use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Factory\UserEntityFactory;
use WebApp\Factory\UserRepositoryFactory;
use WebApp\Lib\MotDePasse;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Services\utilisateur\hook\AfterUserCreatedHookInterface;

class UserCreation
{
    /**
     * @param UserEntityFactory $entityFactory
     * @param UserRepositoryFactory $repositoryFactory
     * @param AfterUserCreatedHookInterface[] $hooks
     */
    public function __construct(
        private UserEntityFactory $entityFactory,
        private UserRepositoryFactory $repositoryFactory,
        #[InjectArray(AfterUserCreatedHookInterface::class)] private array $hooks
    ) {}

    /**
     * @throws DataNotFoundException
     * @return array{user : Utilisateur, motDePasseClair : string}
     */
    public function execute(UserCreateDtoForm $form): array
    {
        $motDePasseClair = MotDePasse::genererMDPaleatoire();

        $user = $this->entityFactory->createFromRequest($form);
        $user->setMotDePasse(MotDePasse::genereMDP($motDePasseClair));

        $repository = $this->repositoryFactory->getRepositoryByRole($form->getRole());
        $repository->save($user);

        foreach ($this->hooks as $hook) {
            if ($hook->supports($form)) {
                $hook->handle($user, $form);
            }
        }

        return [$user, $motDePasseClair];
    }
}