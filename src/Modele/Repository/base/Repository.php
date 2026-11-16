<?php

namespace WebApp\Modele\Repository\base;

use PDO;
use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * Repository générique ayant les méthodes CRUD basique
 * @template E of Entity
 */
abstract class Repository
{
    /**
     * sauvegarde une entité
     * @param E $entity
     * @return bool
     */
    function save(Entity $entity) : bool
    {
        $rawColumns = $this->getColumns();
        $colums = join(", ", $rawColumns);
        $values = "";
        $size = count($rawColumns);
        for ($i = 0; $i < $size; $i++) {
            if($i+1==$size){
                $values .= ":".$rawColumns[$i];
            }else {
                $values .= ":".$rawColumns[$i].",";
            }
        }

        $sql = "INSERT INTO {$this->getEntityName()} ($colums) VALUES ($values)";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        return $statement->execute($this->formatData($entity));
    }

    /**
     * updates les champs modifiable d'une entité
     * @param E $entity
     * @return void
     */
    function update(Entity $entity): void
    {

        $rawColumns = $this->getMutableColumns();

        if(empty($rawColumns)) return;

        $setClauses = array_map(function($col) {
            return "{$col} = :{$col}";
        }, $rawColumns);

        $request = implode(', ', $setClauses);

        $sql = "UPDATE {$this->getEntityName()} SET $request WHERE {$this->getPrimaryKeyName()} = :key";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);

        $statement->execute(array_merge($this->formatMutableData($entity), ["key" => $this->getEntityPrimaryKey($entity) ]));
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