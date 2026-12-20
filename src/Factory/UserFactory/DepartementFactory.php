<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\user\BasicUserEnricher;
use WebApp\Factory\Enricher\user\DepartementUserFormEnricher;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\cache\DepartementCachedRepository;

/**
 * Factory de création d'administrateurs de département ({@see Role::Departement})
 * à partir d'un formulaire utilisateur.
 *
 * Orchestre {@see BasicUserEnricher} et {@see DepartementUserFormEnricher} (doté de
 * l'injecteur de départements) sur {@see BuilderDepartement} via le Template Method
 * de {@see AbstractUserFactory}.
 */
#[Factory]
class DepartementFactory extends AbstractUserFactory implements UserCreateFactoryInterface
{
    /**
     * @param DepartementInjectorInterface $injector Injecteur des départements, résolu depuis {@see DepartementCachedRepository}.
     */
    public function __construct(
        #[Inject(DepartementCachedRepository::class)] private DepartementInjectorInterface $injector,
    ) {}

    /**
     * Indique si cette factory prend en charge la création pour le rôle donné.
     *
     * @param Role|null $role Rôle ciblé, ou `null` si non spécifié.
     *
     * @return bool `true` uniquement pour {@see Role::Departement}.
     */
    public function supports(?Role $role): bool
    {
        return $role === Role::Departement;
    }

    /**
     * Retourne la liste ordonnée des enrichisseurs appliqués à un administrateur de département.
     *
     * @return list<BasicUserEnricher|DepartementUserFormEnricher> Enrichisseur de base puis enrichisseur départemental.
     */
    function getEnrichers(): array
    {
        return [
            new BasicUserEnricher(),
            new DepartementUserFormEnricher($this->injector),
        ];
    }

    /**
     * Retourne l'instance de builder dédiée aux administrateurs de département.
     *
     * @return BuilderDepartement Builder initialisé pour l'entité département.
     */
    function getBuilder(): BuilderUtilisateur
    {
        return new BuilderDepartement();
    }
}
