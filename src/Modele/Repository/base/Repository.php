<?php

namespace WebApp\Modele\Repository\base;

use PDO;
use PDOStatement;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\FindInjectorInterface;
use WebApp\Modele\Repository\base\Savor\Savor;

/**
 * Repository générique ayant les méthodes CRUD basique
 * @template E of Entity
 * @template-implements RepositoryInterface<E>
 */
abstract class Repository implements Savor, UpdatableRepository, FindInjectorInterface, RepositoryInterface
{
    public function save(Entity $entity): bool
    {
        $rawColumns = $this->getColumns();
        $columns = implode(", ", $rawColumns);
        $values = ":" . implode(", :", $rawColumns);

        $sql = "INSERT INTO {$this->getEntityName()} ($columns) VALUES ($values)";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);

        $this->bindValues($this->formatData($entity), $statement);

        return $statement->execute();
    }


    protected function bindValues(array $values, PdoStatement $statement): void
    {
        foreach ($values as $key => $value) {
            $param = $key;
            $type = match (true) {
                is_bool($value) => \PDO::PARAM_BOOL,
                is_int($value)  => \PDO::PARAM_INT,
                is_null($value) => \PDO::PARAM_NULL,
                default         => \PDO::PARAM_STR,
            };
            $statement->bindValue($param, $value, $type);
        }
    }

    public function update(Entity $entity): void
    {
        $rawColumns = $this->getMutableColumns();

        if (empty($rawColumns)) {
            return;
        }

        $setClauses = array_map(fn($col) => "{$col} = :{$col}", $rawColumns);
        $request = implode(', ', $setClauses);

        $sql = "UPDATE {$this->getEntityName()} SET $request WHERE {$this->getPrimaryKeyName()} = :key";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);

        $data = array_merge(
            $this->formatMutableData($entity),
            ["key" => $this->getEntityPrimaryKey($entity)]
        );

        $this->bindValues($data, $statement);
        $statement->execute();
    }

    /**
     * Supprime une entité de la db
     * @param E $entity
     * @return void
     */
    function delete(Entity $entity){
        $this->deleteFromPrimaryKey($this->getEntityPrimaryKey($entity));
    }

    function deleteFromPrimaryKey(int|string $key): void
    {
        $sql = "DELETE FROM {$this->getEntityName()} WHERE {$this->getPrimaryKeyName()} = :key";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(["key" => $key]);
    }

    /**
     * Récupère toutes les informations d'une entité
     * @param int|string $id
     * @return E
     * @throws \Exception
     */
    function findByPrimaryKey(int|string $id) : Entity{
        return $this->findByKey($this->getPrimaryKeyName(), $id, "p");
    }

    /**
     * @param string $keyName
     * @param int|string $value
     * @return E
     * @throws \Exception
     */
    protected function findByKey(string $keyName, int|string $value) : Entity {
        $sql = "SELECT * FROM {$this->getEntityName()} WHERE $keyName = :key";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(["key" => $value]);

        $entity = $statement->fetch();
        if($entity === false){
            throw new \Exception("{$this->getEntityName()} avec $value n'existe pas");
        }

        return $this->create($entity);
    }


    /**
     * @param string $keyName
     * @param int|string $value
     * @return E[]
     */
    protected function findByField(string $keyName, int|string $value): array {
        $sql = "SELECT * FROM {$this->getEntityName()} WHERE $keyName = :key";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(["key" => $value]);

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        return array_map(function($entity){
            return $this->create($entity);
        }, $rows);
    }


    /**
     * Récupère toutes les entités d'une table
     * @return E[]
     */
    function findAll() : array{
        $sql = "SELECT * FROM {$this->getEntityName()}";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute();
        $entityDto = $statement->fetchAll(PDO::FETCH_ASSOC);

        $entities = [];
        foreach($entityDto as $entity){
            $entities[] = $this->create($entity);
        }
        return $entities;
    }

    /**
     * Crée une entité PHP depuis la base de donnée
     * @param array $data
     * @return E
     */
    protected abstract function create(array $data) : Entity;


    /**
     * Récupère le nom de la table
     * @return string
     */
    protected abstract function getEntityName() : string;

    /**
     * Récupère le nom de la clé primaire de la table
     * @return string
     */
    protected abstract function getPrimaryKeyName() : string;

    /**
     * Récupère toutes les colonnes de la table
     * @return array
     */
    protected abstract function getColumns(): array;

    /**
     * Récupère seulement les colonnes modifiables de la table
     * @return array
     */
    protected abstract function getMutableColumns(): array;

    /**
     * Récupère la clé primaire du entité
     * @param E $entity
     * @return int|string
     */
    protected abstract function getEntityPrimaryKey(Entity $entity) : int|string;

    /**
     * formate toutes les données nécessaire d'une entité
     * @param E $entity
     * @return array
     */
    protected abstract function formatData(Entity $entity) : array;

    /**
     * formate seulement les données qui sont modifiable d'une entité
     * @param E $entity
     * @return array
     */
    protected abstract function formatMutableData(Entity $entity) : array;

}