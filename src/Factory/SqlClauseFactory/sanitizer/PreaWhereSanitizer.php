<?php

declare(strict_types=1);

namespace WebApp\Factory\SqlClauseFactory\sanitizer;

use WebApp\Factory\SqlClauseFactory\traits\ForbiddenRoleTraits;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Service d'assainissement des critères SQL `WHERE` pour le rôle PREA.
 *
 * Utilise {@see ForbiddenRoleTraits} afin d'exclure les comptes administrateurs système
 * ({@see Role::AdminSystem}) et PREA ({@see Role::PREA}) des filtres de recherche
 * appliqués à la liste des utilisateurs.
 */
final class PreaWhereSanitizer
{
    use ForbiddenRoleTraits;

    /**
     * Rôles exclus des critères de filtrage de la liste des utilisateurs pour le rôle PREA.
     *
     * @var list<Role>
     */
    private const array FORBIDDEN_ROLES = [
        Role::AdminSystem,
        Role::PREA,
    ];

    /**
     * Nettoie les critères `WHERE` de la liste des utilisateurs en retirant les rôles interdits.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` structurés par opérateur et champ.
     * @param Utilisateur $user Utilisateur PREA courant à l'origine de la requête.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $this->applyForbiddenRoles($whereCriteria, self::FORBIDDEN_ROLES);
    }
}
