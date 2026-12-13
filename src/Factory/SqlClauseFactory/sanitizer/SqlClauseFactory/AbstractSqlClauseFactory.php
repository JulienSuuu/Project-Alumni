<?php

declare(strict_types=1);

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

/**
 * @template T of Utilisateur
 * @template-implements SqlClauseFactoryInterface<T>
 */
abstract class AbstractSqlClauseFactory implements SqlClauseFactoryInterface
{
    /**
     * Surchargé uniquement par les rôles ayant des règles de nettoyage spécifiques.
     *
     * @param array<string, array<string, mixed>> $whereCriteria
     * @return array<string, array<string, mixed>>
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $whereCriteria;
    }

    public function sanitizeCandidatureListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $whereCriteria;
    }

    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $whereCriteria;
    }
}