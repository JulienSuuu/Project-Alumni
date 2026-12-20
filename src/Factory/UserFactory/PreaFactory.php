<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\Enricher\user\BasicUserEnricher;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderPrea;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Factory de création d'utilisateurs PREA ({@see Role::PREA})
 * à partir d'un formulaire utilisateur.
 *
 * S'appuie sur {@see BasicUserEnricher} et {@see BuilderPrea} via le Template Method
 * défini dans {@see AbstractUserFactory}.
 */
#[Factory]
class PreaFactory extends AbstractUserFactory implements UserCreateFactoryInterface
{
    /**
     * Indique si cette factory prend en charge la création pour le rôle donné.
     *
     * @param Role|null $role Rôle ciblé, ou `null` si non spécifié.
     *
     * @return bool `true` uniquement pour {@see Role::PREA}.
     */
    public function supports(?Role $role): bool
    {
        return $role === Role::PREA;
    }

    /**
     * Retourne les enrichisseurs appliqués lors de la construction d'un utilisateur PREA.
     *
     * @return list<BasicUserEnricher> Liste contenant l'enrichisseur de base utilisateur.
     */
    function getEnrichers(): array
    {
        return [
            new BasicUserEnricher(),
        ];
    }

    /**
     * Retourne l'instance de builder dédiée aux utilisateurs PREA.
     *
     * @return BuilderPrea Builder initialisé pour l'entité PREA.
     */
    function getBuilder(): BuilderUtilisateur
    {
        return new BuilderPrea();
    }
}
