<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\SqlClauseFactory\sanitizer\AlumniWhereSanitizer;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Factory de clauses SQL `WHERE` pour le rôle Alumni ({@see Role::Alumni}).
 *
 * Délègue l'assainissement des filtres de recherche à {@see AlumniWhereSanitizer}.
 *
 * @extends AbstractSqlClauseFactory<Alumni>
 */
#[Factory]
class AlumniClauseFactory extends AbstractSqlClauseFactory
{
    /**
     * @param AlumniWhereSanitizer $sanitizer Service d'assainissement des critères `WHERE`.
     */
    public function __construct(
        private AlumniWhereSanitizer $sanitizer
    ) {}

    /**
     * Indique si cette factory s'applique au rôle Alumni.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     *
     * @return bool `true` uniquement pour {@see Role::Alumni}.
     */
    public function supports(?Role $role): bool
    {
        return $role === Role::Alumni;
    }

    /**
     * Retourne les clauses `WHERE` de candidature pour un Alumni (aucune clause additionnelle car interdit).
     *
     * @param Alumni $user Utilisateur Alumni courant.
     *
     * @return array<string, mixed> Tableau vide.
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return [];
    }

    /**
     * Retourne les clauses `WHERE` de liste d'utilisateurs pour un Alumni (aucune clause additionnelle car interdit).
     *
     * @param Alumni $user Utilisateur Alumni courant.
     *
     * @return array<string, mixed> Tableau vide.
     */
    public function getUserListClauseForUser(Utilisateur $user): array
    {
        return [];
    }

    /**
     * Assainit les critères de filtrage d'événements selon le département principal de l'Alumni.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param Alumni $user Utilisateur Alumni courant dont les départements sont inspectés.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array
    {
        $departements = $user->getNamedDepartements();
        $allowedDepartement = $departements[0] ?? null;

        return $this->sanitizer->sanitize(
            whereCriteria: $whereCriteria,
            allowedDepartement: $allowedDepartement,
        );
    }

    /**
     * Retourne la clause `WHERE` restreignant les événements aux départements de l'Alumni.
     *
     * @param Alumni $user Utilisateur Alumni courant.
     *
     * @return array{exists: array{departements: list<string>}} Clause `exists` sur les départements autorisés.
     */
    public function getEventListClauseForUser(Utilisateur $user): array
    {
        return [
            'exists' => [
                'departements' => $user->getNamedDepartements(),
            ],
        ];
    }
}
