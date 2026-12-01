<?php

namespace WebApp\Modele\Repository\utilisateur\extension\base;

use PDO;
use PDOStatement;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\SqlQueryInterface;

abstract class AbstractPaginatedLookupRepository
{
    protected function executePageQuery(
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

    protected function executeCountQuery(SqlQueryInterface $builder): int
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
}