<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\user\AlumniFormEnricher;
use WebApp\Factory\Enricher\user\BasicUserEnricher;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

/**
 * Factory de création d'utilisateurs Alumni ({@see Role::Alumni})
 * à partir d'un formulaire utilisateur.
 *
 * Orchestre {@see BasicUserEnricher} et {@see AlumniFormEnricher} (doté de
 * l'injecteur de parcours) sur {@see BuilderAlumni} via le Template Method
 * de {@see AbstractUserFactory}.
 */
#[Factory]
class AlumniFactory extends AbstractUserFactory implements UserCreateFactoryInterface
{
    /**
     * @param AlumniParcoursInjectorInterface $injector Injecteur des parcours Alumni, résolu depuis {@see AlumniParcoursRepository}.
     */
    public function __construct(
        #[Inject(AlumniParcoursRepository::class)] private AlumniParcoursInjectorInterface $injector,
    ) {}

    /**
     * Indique si cette factory prend en charge la création pour le rôle donné.
     *
     * @param Role|null $role Rôle ciblé, ou `null` si non spécifié.
     *
     * @return bool `true` uniquement pour {@see Role::Alumni}.
     */
    public function supports(?Role $role): bool
    {
        return $role === Role::Alumni;
    }

    /**
     * Retourne la liste ordonnée des enrichisseurs appliqués à un Alumni.
     *
     * @return list<BasicUserEnricher|AlumniFormEnricher> Enrichisseur de base puis enrichisseur de parcours.
     */
    function getEnrichers(): array
    {
        return [
            new BasicUserEnricher(),
            new AlumniFormEnricher($this->injector),
        ];
    }

    /**
     * Retourne l'instance de builder dédiée aux utilisateurs Alumni.
     *
     * @return BuilderAlumni Builder initialisé pour l'entité Alumni.
     */
    function getBuilder(): BuilderUtilisateur
    {
        return new BuilderAlumni();
    }
}
