<?php

namespace WebApp\Modele\Repository\utilisateur\extension\base;

use PDO;
use PDOStatement;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\SqlQueryInterface;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;

class PaginatedLookupRepository
{
    public function executePageQuery(
        SqlQueryInterface $builder,
        PaginatedSqlQueryBuilder $paginated
    ): PDOStatement|false {
        [$sql, $params] = $builder->build();
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $stmt = $pdo->prepare($sql);
        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        if ($paginated->getLimit() !== null && $paginated->getOffset() !== null) {
            $stmt->bindValue(':limit', $paginated->getLimit(), PDO::PARAM_INT);
            $stmt->bindValue(':offset', $paginated->getOffset(), PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt;
    }

    public function executeCountQuery(SqlQueryInterface $builder): int
    {
        [$sql, $params] = $builder->buildCount();

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function getMaxPage(PaginatedConfigInterface $config, int $perPage): int
    {
        $allowed = $config->getPerPageConfig();
        $max = $config->getMaxPerPageConfig();
        $min = $config->getMinPerPageConfig();

        if ($allowed === []) {
            return max($min, min($max, $perPage));
        }

        if (in_array($perPage, $allowed, true)) {
            return $perPage;
        }

        if ($perPage > $max) {
            return min($max, max($allowed));
        }

        $closest = $allowed[0];
        $minDiff = abs($closest - $perPage);

        foreach ($allowed as $option) {
            $diff = abs($option - $perPage);

            if ($diff < $minDiff) {
                $minDiff = $diff;
                $closest = $option;
            }
        }

        return $closest;
    }
}