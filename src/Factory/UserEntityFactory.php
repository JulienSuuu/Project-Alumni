<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;

/**
 * Factory chargée de déléguer la création d'une entité {@see Utilisateur}
 * à l'implémentation de {@see UserCreateFactoryInterface} adaptée au rôle du formulaire.
 *
 * Les factories spécialisées sont injectées automatiquement via {@see InjectArray}
 * et sélectionnées selon leur méthode {@see UserCreateFactoryInterface::supports()}.
 */
#[Factory]
class UserEntityFactory
{
    /**
     * @param list<UserCreateFactoryInterface> $factories Factories spécialisées injectées par le conteneur selon le rôle.
     */
    public function __construct(
        #[InjectArray(UserCreateFactoryInterface::class)]
        private array $factories
    ) {}

    /**
     * Instancie un objet {@see Utilisateur} à partir d'un DTO de création déjà validé.
     *
     * L'évaluation s'effectue dans l'ordre d'injection : la première factory retournant
     * `true` à `supports($form->getRole())` est utilisée.
     *
     * @param UserCreateDtoForm $form Formulaire de création hydraté et vérifié.
     *
     * @return Utilisateur|null Entité utilisateur prête à être persistée, ou `null` si la factory retenue ne produit rien.
     *
     * @throws DataNotFoundException Si aucune factory ne supporte le rôle porté par le formulaire.
     */
    public function createFromRequest(UserCreateDtoForm $form): ?Utilisateur
    {
        foreach ($this->factories as $factory) {
            if ($factory->supports($form->getRole())) {
                return $factory->createFromForm($form);
            }
        }

        throw new DataNotFoundException();
    }
}
