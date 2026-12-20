<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer;

use WebApp\Factory\SqlClauseFactory\traits\ForbiddenDepartementTraits;
use WebApp\Factory\SqlClauseFactory\traits\ForbiddenEtatTraits;
use WebApp\Factory\SqlClauseFactory\traits\ForbiddenRoleTraits;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Service d'assainissement des critères SQL `WHERE` pour le rôle Alumni.
 *
 * Combine {@see ForbiddenDepartementTraits}, {@see ForbiddenRoleTraits} et
 * {@see ForbiddenEtatTraits} afin d'exclure les rôles privilégiés, masquer les
 * états de publication clôturés ou fermés et protéger le périmètre départemental.
 */
class AlumniWhereSanitizer
{
    use ForbiddenDepartementTraits;
    use ForbiddenRoleTraits;
    use ForbiddenEtatTraits;

    /**
     * Rôles exclus des filtres de recherche accessibles à un Alumni.
     *
     * @var list<Role>
     */
    private const array FORBIDDEN_ROLES = [
        Role::AdminSystem,
        Role::PREA,
        Role::Departement,
    ];

    /**
     * États de publication exclus des critères de filtrage pour un Alumni.
     *
     * @var list<EtatPublication>
     */
    private const array FORBIDDEN_ETATS = [
        EtatPublication::CLOTURE,
        EtatPublication::FERME,
    ];

    /**
     * Nettoie les critères `WHERE` selon les rôles et états interdits, puis applique
     * la protection du département autorisé si renseigné.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` structurés par opérateur et champ.
     * @param string|int|null $allowedDepartement Identifiant ou nom du département autorisé, ou `null` si absent.
     * @param string $departementFilterKey Clé de champ département utilisée dans `not_equals` (par défaut `'nom_departement'`).
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitize(
        array $whereCriteria,
        string|int|null $allowedDepartement,
        string $departementFilterKey = 'nom_departement',
    ): array {
        $whereCriteria = $this->applyForbiddenRoles($whereCriteria, self::FORBIDDEN_ROLES);

        $whereCriteria = $this->applyForbiddenEtatsPublication($whereCriteria, self::FORBIDDEN_ETATS);

        if ($allowedDepartement !== null && trim((string) $allowedDepartement) !== '') {
            $whereCriteria = $this->applyAllowedDepartement(
                $whereCriteria,
                $allowedDepartement,
                $departementFilterKey,
            );
        }

        return $whereCriteria;
    }
}
