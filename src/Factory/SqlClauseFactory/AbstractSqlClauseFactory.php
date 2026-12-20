<?php

declare(strict_types=1);

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

/**
 * Classe de base pour les factories de clauses SQL `WHERE` dépendant du rôle utilisateur.
 *
 * Fournit des implémentations neutres (identité) pour les méthodes de nettoyage de filtres,
 * afin que les sous-classes ne surchargent que les règles spécifiques.
 *
 * @template T of Utilisateur Type d'entité utilisateur cible associé à la factory.
 *
 * @implements SqlClauseFactoryInterface<T>
 */
abstract class AbstractSqlClauseFactory implements SqlClauseFactoryInterface
{
    /**
     * Nettoie ou restreint les critères de filtrage de la liste des utilisateurs.
     *
     * Surchargé uniquement par les rôles ayant des règles de nettoyage spécifiques.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param Utilisateur $user Utilisateur courant à l'origine de la requête.
     *
     * @return array<string, array<string, mixed>> Critères assainis prêts pour la fusion avec les clauses de rôle.
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $whereCriteria;
    }

    /**
     * Nettoie ou restreint les critères de filtrage de la liste des candidatures.
     *
     * Surchargé uniquement par les rôles ayant des règles de nettoyage spécifiques.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param Utilisateur $user Utilisateur courant à l'origine de la requête.
     *
     * @return array<string, array<string, mixed>> Critères assainis prêts pour la fusion avec les clauses de rôle.
     */
    public function sanitizeCandidatureListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $whereCriteria;
    }

    /**
     * Nettoie ou restreint les critères de filtrage de la liste des événements.
     *
     * Surchargé uniquement par les rôles ayant des règles de nettoyage spécifiques.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param Utilisateur $user Utilisateur courant à l'origine de la requête.
     *
     * @return array<string, array<string, mixed>> Critères assainis prêts pour la fusion avec les clauses de rôle.
     */
    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $whereCriteria;
    }
}
