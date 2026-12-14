<?php

declare(strict_types=1);

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Factory\SqlClauseFactory\AbstractSqlClauseFactory;
use WebApp\Services\utilisateur\UtilisateurService;

#[Factory]
class WhereClauseFactory
{

    /**
     * @param AbstractSqlClauseFactory[] $factories
     */
    public function __construct(
        private UtilisateurService $utilisateurService,
        #[InjectArray(AbstractSqlClauseFactory::class)] private array $factories,
    ) {
    }

    /**
     * @throws DataNotFoundException
     * @throws ForbiddenException
     * @return array<string, mixed>
     */
    public function getClauseCandidatureForUser(string $id, array $whereClause): array
    {
        $user = $this->utilisateurService->getUtilisateurById($id);


        $roleClause = [];
        $sanitizedWhere = $whereClause;

        foreach ($this->factories as $factory) {
            if ($factory->supports($user->getRole())) {
                $sanitizedWhere = $factory->sanitizeCandidatureListWhere($whereClause, $user);
                $roleClause = $factory->getCandidatureClauseForUser($user);
                break;
            }
        }
        return $this->mergeClauses($roleClause, $sanitizedWhere);
    }

    /**
     * @throws DataNotFoundException
     * @throws ForbiddenException
     */
    public function getClauseUserListForUser(string $id, array $whereClause): array
    {
        $user = $this->utilisateurService->getUtilisateurById($id);

        $roleClause = [];
        $sanitizedWhere = $whereClause;

        foreach ($this->factories as $factory) {
            if ($factory->supports($user->getRole())) {
                $sanitizedWhere = $factory->sanitizeUserListWhere($whereClause, $user);
                $roleClause = $factory->getUserListClauseForUser($user);
                break;
            }
        }

        $merged = $this->mergeClauses($sanitizedWhere, $roleClause);

        if ($user->getId() !== '') {
            $existingIds = $merged['not_equals']['id'] ?? [];
            $idsArray = is_array($existingIds) ? $existingIds : [$existingIds];
            $merged['not_equals']['id'] = array_values(array_unique([...$idsArray, $user->getId()]));
        }

        return $merged;
    }

    /**
     * Fusionne deux ensembles de clauses SQL (opérateur => [champ => valeurs])
     *
     * @param array<string, mixed> $userWhere
     * @param array<string, mixed> $roleClause
     * @return array<string, mixed>
     */
    public function mergeClauses(array $userWhere, array $roleClause): array
    {
        $merged = $userWhere;

        foreach ($roleClause as $operator => $fields) {
            if (!is_array($fields)) {
                continue;
            }

            foreach ($fields as $field => $values) {
                $existing = $merged[$operator][$field] ?? [];

                if (is_array($existing) && is_array($values)) {
                    $combined = [...$existing, ...$values];

                    $hasNestedArrays = array_any($combined, function ($array) {return is_array($array);});
                    $merged[$operator][$field] = $hasNestedArrays
                        ? $combined
                        : array_values(array_unique($combined));
                } else {
                    $merged[$operator][$field] = $values;
                }
            }
        }

        return $merged;
    }


    /**
     * @throws DataNotFoundException
     * @throws ForbiddenException
     * @return array<string, mixed>
     */
    public function getClauseUserEventList(string $id, array $whereClause): array
    {
        $utilisateur = $this->utilisateurService->getUtilisateurById($id);

        $roleClause = [];
        $sanitizedWhere = $whereClause;
        foreach ($this->factories as $factory) {
            if ($factory->supports($utilisateur->getRole())) {
                $sanitizedWhere = $factory->sanitizeEventListWhere($whereClause, $utilisateur);
                $roleClause = $factory->getEventListClauseForUser($utilisateur);
                break;
            }
        }
        return $this->mergeClauses($roleClause, $sanitizedWhere);
    }
}