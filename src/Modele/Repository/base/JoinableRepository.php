<?php

namespace WebApp\Modele\Repository\base;

use Exception;
use PDO;
use PDOException;
use PDOStatement;
use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * Classe générique gérant l'héritaage à deux niveaux
 * @template E of Entity
 * @template-extends Repository<E>
 */
abstract class JoinableRepository extends Repository
{
    /**
     * Enregistre en premier le parent puis l'enfant
     * Rollback si il y a une erreur.
     * @throws PDOException
     */
    public function save(Entity $entity): bool
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        try {
            $pdo->beginTransaction();

            parent::save($entity);

            $childColumns = $this->getChildColumns();
            $columns = implode(',', $childColumns);
            $placeholders = implode(", ", array_map(fn($col) => ":$col", $childColumns));

            $sql = "INSERT INTO {$this->getChildEntityName()} ($columns) VALUES ($placeholders)";
            $stmt = $pdo->prepare($sql);
            $this->executeWithTypedParameters($stmt, $this->formatChildData($entity));

            $pdo->commit();
            return true;
        }catch (PDOException $e){
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Récupère toutes les entités en faisant la jointure entre parent et enfant
     * @return E[]
     */
    public function findAll(): array
    {
        $parentColumns = $this->getPrefixedColumns("p", $this->getColumns(), 'parent_id');
        $childColumns = $this->getPrefixedColumns('c', $this->getChildColumns(), 'child_id');

        $columns = implode(", ", array_merge($parentColumns, $childColumns));

        $sql = "SELECT $columns FROM {$this->getEntityName()} p
                JOIN {$this->getChildEntityName()} c
                ON {$this->getJoinCondition()}";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $entityDtos = $statement->fetchAll(PDO::FETCH_ASSOC);

        $entities = [];
        foreach ($entityDtos as $entityData) {
            $entities[] = $this->create($entityData);
        }

        return $entities;
    }

    /**
     * Recherche toutes les entités correspondant à une valeur (pour les clés non uniques, ex: ville, rôle...)
     *
     * @return E[]
     */
    protected function findByField(string $keyName, int|string $value, string $alias = 'c'): array {
        $statement = $this->find($alias, $keyName, $value);

        $entityDtos = $statement->fetchAll(PDO::FETCH_ASSOC);

        $entities = [];
        foreach ($entityDtos as $entityData) {
            $entities[] = $this->create($entityData);
        }

        return $entities;
    }

    /**
     * Met a jour le parent puis l'enfant
     * @param E $entity
     * @return void
     */
    public function update(Entity $entity): void
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        try {
            $pdo->beginTransaction();

            parent::update($entity);

            $rawMutableChildColumns = $this->getChildMutableColumns();

            if(!empty($rawMutableChildColumns)){
                $setClauses = array_map(fn($col) => "{$col} = :{$col}", $rawMutableChildColumns);
                $setRequest = implode(', ', $setClauses);

                $sql = "UPDATE {$this->getChildEntityName()} SET $setRequest WHERE {$this->getChildPrimaryKeyName()} = :key";
                $stmt = $pdo->prepare($sql);

                $this->executeWithTypedParameters($stmt,
                    array_merge(
                    $this->formatMutableChildData($entity),
                    ["key" => $this->getEntityPrimaryKey($entity)]
                ));
            }

            $pdo->commit();

        }catch (PDOException $e){
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Méthode générique recherchant une entité portant la clé sur une table spécifique (p ou c)
     *
     * @return E
     * @throws Exception
     */
    protected function findByKey(string $keyName, int|string $value, string $alias = 'c'): Entity {
        $statement = $this->find($alias, $keyName, $value);

        $entity = $statement->fetch(PDO::FETCH_ASSOC);
        if($entity === false){
            throw new Exception("{$this->getChildEntityName()} avec $value n'existe pas");
        }

        return $this->create($entity);
    }

    private function executeWithTypedParameters(PDOStatement $statement, array $parameters) : void
    {
        foreach ($parameters as $key => $value){
            $type = match (true) {
                is_bool($value) => PDO::PARAM_BOOL,
                is_int($value) => PDO::PARAM_INT,
                is_null($value) => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            };
            $statement->bindValue(':' . $key, $value, $type);
        }
        $statement->execute();
    }

    protected abstract function getChildEntityName(): string;
    protected abstract function getChildPrimaryKeyName(): string;
    protected abstract function getChildColumns(): array;
    protected abstract function getChildMutableColumns(): array;
    protected abstract function getJoinCondition(): string;

    protected abstract function formatChildData(Entity $entity): array;
    protected abstract function formatMutableChildData(Entity $entity): array;

    private function getPrefixedColumns(string $alias, array $columns, string $idAlias): array
    {
        return array_map(function($col) use ($alias, $idAlias) {
            if ($col === $this->getPrimaryKeyName()) {
                return "{$alias}.{$this->getPrimaryKeyName()} AS {$idAlias}";
            }
            return "{$alias}." . $col;
        }, $columns);
    }

    /**
     * @param string $alias
     * @param string $keyName
     * @param int|string $value
     * @return false|PDOStatement
     */
    protected function find(string $alias, string $keyName, int|string $value): PDOStatement|false
    {
        $parentColumns = $this->getPrefixedColumns("p", $this->getColumns(), 'parent_id');
        $childColumns = $this->getPrefixedColumns('c', $this->getChildColumns(), 'child_id');

        $columns = implode(", ", array_merge($parentColumns, $childColumns));

        $sql = "SELECT $columns FROM {$this->getEntityName()} p
                JOIN {$this->getChildEntityName()} c
                ON {$this->getJoinCondition()}
                WHERE $alias.$keyName = :key";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->bindValue(":key", $value);
        $statement->execute();
        return $statement;
    }
}