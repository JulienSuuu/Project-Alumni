<?php

namespace WebApp\Modele\Repository\base;

use PDO;
use PDOStatement;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\FindInjectorInterface;
use WebApp\Modele\Repository\base\Savor\Savor;

/**
 * Repository abstrait générique fournissant les opérations CRUD de base et la résolution
 * d'entités `E` depuis une base PostgreSQL.
 *
 * @template E of Entity
 * @implements RepositoryInterface<E>
 */
abstract class Repository implements Savor, UpdatableRepository, FindInjectorInterface, RepositoryInterface
{
    /**
     * Insère une nouvelle entité en base de données.
     *
     * @param E $entity Entité à persister.
     *
     * @return bool `true` si l'exécution de la requête réussit.
     */
    public function save(Entity $entity): bool
    {
        $rawColumns = $this->getColumns();
        $columns = implode(', ', $rawColumns);
        $values = ':' . implode(', :', $rawColumns);

        $sql = "INSERT INTO {$this->getEntityName()} ($columns) VALUES ($values)";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);

        $this->bindValues($this->formatData($entity), $statement);

        return $statement->execute();
    }

    /**
     * Lie un dictionnaire de paramètres nommés à un `PDOStatement` en castant les types PDO.
     *
     * @param array<string, mixed> $values Paramètres `nom => valeur` à lier.
     * @param PDOStatement $statement Requête préparée cible.
     *
     * @return void
     */
    protected function bindValues(array $values, PDOStatement $statement): void
    {
        foreach ($values as $key => $value) {
            $param = $key;
            $type = match (true) {
                is_bool($value) => PDO::PARAM_BOOL,
                is_int($value)  => PDO::PARAM_INT,
                is_null($value) => PDO::PARAM_NULL,
                default         => PDO::PARAM_STR,
            };
            $statement->bindValue($param, $value, $type);
        }
    }

    /**
     * Met à jour les colonnes mutables d'une entité existante en base de données.
     *
     * Ne déclenche aucune requête si {@see getMutableColumns()} retourne un tableau vide.
     *
     * @param E $entity Entité contenant les nouvelles valeurs.
     *
     * @return void
     */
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
            ['key' => $this->getEntityPrimaryKey($entity)]
        );

        $this->bindValues($data, $statement);
        $statement->execute();
    }

    /**
     * Supprime une entité de la base de données à partir de sa clé primaire.
     *
     * @param E $entity Entité à supprimer.
     *
     * @return void
     */
    public function delete(Entity $entity): void
    {
        $this->deleteFromPrimaryKey($this->getEntityPrimaryKey($entity));
    }

    /**
     * Supprime un enregistrement de la table cible à partir de sa clé primaire.
     *
     * @param int|string $key Valeur de clé primaire.
     *
     * @return void
     */
    public function deleteFromPrimaryKey(int|string $key): void
    {
        $sql = "DELETE FROM {$this->getEntityName()} WHERE {$this->getPrimaryKeyName()} = :key";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(['key' => $key]);
    }

    /**
     * Récupère une entité par sa clé primaire.
     *
     * @param int|string $id Valeur de clé primaire.
     *
     * @return E
     *
     * @throws \Exception Si aucun enregistrement ne correspond.
     */
    public function findByPrimaryKey(int|string $id): Entity
    {
        return $this->findByKey($this->getPrimaryKeyName(), $id, 'p');
    }

    /**
     * Recherche une entité correspondant à une colonne et une valeur données.
     *
     * @param string $keyName Nom de la colonne de recherche.
     * @param int|string $value Valeur recherchée.
     *
     * @return E
     *
     * @throws \Exception Si aucun enregistrement ne correspond.
     */
    protected function findByKey(string $keyName, int|string $value): Entity
    {
        $sql = "SELECT * FROM {$this->getEntityName()} WHERE $keyName = :key";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(['key' => $value]);

        $entity = $statement->fetch();
        if ($entity === false) {
            throw new \Exception("{$this->getEntityName()} avec $value n'existe pas");
        }

        return $this->create($entity);
    }

    /**
     * Recherche toutes les entités correspondant à une colonne et une valeur données.
     *
     * @param string $keyName Nom de la colonne de filtrage.
     * @param int|string $value Valeur recherchée.
     *
     * @return list<E>
     */
    protected function findByField(string $keyName, int|string $value): array
    {
        $sql = "SELECT * FROM {$this->getEntityName()} WHERE $keyName = :key";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(['key' => $value]);

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        return array_map(function ($entity) {
            return $this->create($entity);
        }, $rows);
    }

    /**
     * Récupère toutes les entités de la table associée.
     *
     * @return list<E>
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM {$this->getEntityName()}";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute();
        $entityDto = $statement->fetchAll(PDO::FETCH_ASSOC);

        $entities = [];
        foreach ($entityDto as $entity) {
            $entities[] = $this->create($entity);
        }
        return $entities;
    }

    /**
     * Hydrate une entité PHP à partir d'une ligne brute issue de la base de données.
     *
     * @param array<string, mixed> $data Ligne associative retournée par PDO.
     *
     * @return E
     */
    abstract protected function create(array $data): Entity;

    /**
     * Retourne le nom de la table principale en base de données.
     *
     * @return string
     */
    abstract protected function getEntityName(): string;

    /**
     * Retourne le nom de la colonne clé primaire de la table.
     *
     * @return string
     */
    abstract protected function getPrimaryKeyName(): string;

    /**
     * Retourne la liste complète des colonnes utilisées pour l'insertion.
     *
     * @return list<string>
     */
    abstract protected function getColumns(): array;

    /**
     * Retourne la liste des colonnes mutables utilisées pour la mise à jour.
     *
     * @return list<string>
     */
    abstract protected function getMutableColumns(): array;

    /**
     * Extrait la valeur de clé primaire d'une entité.
     *
     * @param E $entity Entité source.
     *
     * @return int|string
     */
    abstract protected function getEntityPrimaryKey(Entity $entity): int|string;

    /**
     * Formate l'ensemble des données d'une entité pour l'insertion (`INSERT`).
     *
     * @param E $entity Entité source.
     *
     * @return array<string, mixed>
     */
    abstract protected function formatData(Entity $entity): array;

    /**
     * Formate uniquement les données mutables d'une entité pour la mise à jour (`UPDATE`).
     *
     * @param E $entity Entité source.
     *
     * @return array<string, mixed>
     */
    abstract protected function formatMutableData(Entity $entity): array;
}
