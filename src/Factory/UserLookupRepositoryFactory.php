<?php

namespace WebApp\Factory;

use RuntimeException;
use WebApp\Attributes\component\Factory;
use WebApp\Attributes\InjectArray;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedUserLookupInterface;

/**
 * Factory chargée de résoudre l'implémentation de {@see PaginatedUserLookupInterface}
 * adaptée à un rôle et à une clé de contexte (ex. `'user'` ou `'alumni'`).
 *
 * Les dépôts sont injectés automatiquement via {@see InjectArray} et sélectionnés
 * selon leur méthode {@see PaginatedUserLookupInterface::support()}.
 */
#[Factory]
class UserLookupRepositoryFactory
{
    /**
     * @param list<PaginatedUserLookupInterface> $repositories Liste des dépôts paginés enregistrés par le conteneur.
     */
    public function __construct(
        #[InjectArray(PaginatedUserLookupInterface::class)]
        private array $repositories
    ) {}

    /**
     * Résout le dépôt utilisateur paginé correspondant au rôle et à la clé demandés.
     *
     * L'évaluation s'effectue dans l'ordre d'injection : le premier dépôt retournant
     * `true` à `support($role, $key)` est renvoyé.
     *
     * @param Role|null $role Rôle courant de l'utilisateur, ou `null` pour un contexte anonyme/non authentifié.
     * @param string $key Clé du listing cible (par défaut `'user'`).
     *
     * @return PaginatedUserLookupInterface Dépôt compatible avec la combinaison rôle/clé.
     *
     * @throws RuntimeException Si aucun dépôt ne supporte la combinaison `($role, $key)`.
     */
    public function forRole(?Role $role, string $key = 'user'): PaginatedUserLookupInterface
    {
        foreach ($this->repositories as $repository) {
            if ($repository->support($role, $key)) {
                return $repository;
            }
        }

        $roleName = $role?->name ?? 'null';

        throw new RuntimeException(
            sprintf('Aucun PaginatedUserLookupInterface trouvé pour le rôle "%s" et la clé "%s".', $roleName, $key)
        );
    }
}
