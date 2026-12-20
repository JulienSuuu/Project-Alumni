<?php

namespace WebApp\Factory;

use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;

/**
 * Factory chargée de résoudre l'implémentation de {@see UtilisateurRepository}
 * adaptée à un {@see Role} donné.
 *
 * Les dépôts sont injectés automatiquement via {@see InjectArray} et sélectionnés
 * selon leur méthode `supports()`.
 */
class UserRepositoryFactory
{
    /**
     * @param list<UtilisateurRepository> $repository Dépôts utilisateurs injectés automatiquement par le conteneur.
     */
    public function __construct(
        #[InjectArray(UtilisateurRepository::class)]
        private array $repository,
    ) {}

    /**
     * Retourne le dépôt utilisateur compatible avec le rôle fourni.
     *
     * L'évaluation s'effectue dans l'ordre d'injection : le premier dépôt retournant
     * `true` à `supports($role)` est renvoyé.
     *
     * @param Role $role Rôle de l'utilisateur cible.
     *
     * @return UtilisateurRepository Dépôt compatible avec `$role`.
     *
     * @throws DataNotFoundException Si aucun dépôt ne supporte le rôle spécifié.
     */
    public function getRepositoryByRole(Role $role): UtilisateurRepository
    {
        foreach ($this->repository as $repo) {
            if ($repo->supports($role)) {
                return $repo;
            }
        }

        throw new DataNotFoundException("Le rôle est inconnu");
    }
}
