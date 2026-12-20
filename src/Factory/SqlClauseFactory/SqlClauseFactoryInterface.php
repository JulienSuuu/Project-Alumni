<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Contrat des factories responsables de la résolution et de l'assainissement
 * des clauses SQL `WHERE` selon le {@see Role} de l'utilisateur courant.
 *
 * Les implémentations concrètes (généralement via {@see AbstractSqlClauseFactory})
 * sont injectées dans {@see \WebApp\Factory\WhereClauseFactory} afin de restreindre
 * le périmètre d'accès aux candidatures, utilisateurs et événements.
 *
 * @template-covariant U of Utilisateur Type d'entité utilisateur cible pris en charge par l'implémentation.
 */
interface SqlClauseFactoryInterface
{
    /**
     * Détermine si cette factory s'applique au rôle fourni.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     *
     * @return bool `true` si la factory gère ce rôle, `false` sinon.
     */
    public function supports(?Role $role): bool;

    /**
     * Retourne les clauses `WHERE` de restriction pour la liste des candidatures.
     *
     * @param U $user Utilisateur courant.
     *
     * @return array<string, mixed> Clauses SQL structurées par opérateur et champ.
     *
     * @throws ForbiddenException Si l'utilisateur n'est pas autorisé à consulter les candidatures.
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array;

    /**
     * Retourne les clauses `WHERE` de restriction pour la liste des utilisateurs.
     *
     * @param U $user Utilisateur courant.
     *
     * @return array<string, mixed> Clauses SQL structurées par opérateur et champ.
     *
     * @throws ForbiddenException Si l'utilisateur n'est pas autorisé à consulter la liste des utilisateurs.
     */
    public function getUserListClauseForUser(Utilisateur $user): array;

    /**
     * Nettoie ou restreint les critères de filtrage `WHERE` fournis pour la liste des utilisateurs.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param U $user Utilisateur courant.
     *
     * @return array<string, array<string, mixed>> Critères assainis prêts pour la fusion.
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array;

    /**
     * Nettoie ou restreint les critères de filtrage `WHERE` fournis pour la liste des événements.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param U $user Utilisateur courant.
     *
     * @return array<string, array<string, mixed>> Critères assainis prêts pour la fusion.
     */
    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array;

    /**
     * Retourne les clauses `WHERE` de restriction pour la liste des événements.
     *
     * @param U $user Utilisateur courant.
     *
     * @return array<string, mixed> Clauses SQL structurées par opérateur et champ.
     */
    public function getEventListClauseForUser(Utilisateur $user): array;
}
