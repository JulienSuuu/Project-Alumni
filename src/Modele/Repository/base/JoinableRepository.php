<?php

namespace WebApp\Modele\Repository\base;

use Exception;
use PDO;
use PDOException;
use PDOStatement;
use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * Repository abstrait gérant la persistance d'entités réparties sur deux tables liées
 * (héritage à deux niveaux : table parente `p` et table enfant `c`).
 *
 * @template E of Entity
 * @extends Repository<E>
 */
abstract class JoinableRepository extends Repository
{
    /**
     * Enregistre l'entité parente puis l'enregistrement enfant.
     *
     * Effectue un rollback et relance l'exception si une erreur PDO survient.
     *
     * @param E $entity Entité à persister.
     *
     * @return bool `true` si la transaction est validée.
     *
     * @throws PDOException Si l'insertion parente ou enfant échoue.
     */
    public function save(Entity $entity): bool
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        try {
            $pdo->beginTransaction();

            parent::save($entity);

            $childColumns = $this->getChildColumns();
            $columns = implode(', ', $childColumns);
            $placeholders = ':' . implode(', :', $childColumns);

            $sql = "INSERT INTO {$this->getChildEntityName()} ($columns) VALUES ($placeholders)";
            $stmt = $pdo->prepare($sql);

            $this->bindValues($this->formatChildData($entity), $stmt);
            $stmt->execute();

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Récupère toutes les entités en joignant les tables parente et enfant.
     *
     * @return list<E>
     */
    public function findAll(): array
    {
        $parentColumns = $this->getPrefixedColumns('p', $this->getColumns(), 'parent_id');
        $childColumns = $this->getPrefixedColumns('c', $this->getChildColumns(), 'child_id');

        $columns = implode(', ', array_merge($parentColumns, $childColumns));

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
     * Recherche toutes les entités correspondant à une valeur sur un champ non unique.
     *
     * @param string $keyName Nom de la colonne de filtrage.
     * @param int|string $value Valeur recherchée.
     * @param string $alias Alias de table cible (`'p'` ou `'c'`, par défaut `'c'`).
     *
     * @return list<E>
     */
    protected function findByField(string $keyName, int|string $value, string $alias = 'c'): array
    {
        $statement = $this->find($alias, $keyName, $value);

        $entityDtos = $statement->fetchAll(PDO::FETCH_ASSOC);

        $entities = [];
        foreach ($entityDtos as $entityData) {
            $entities[] = $this->create($entityData);
        }

        return $entities;
    }

    /**
     * Met à jour l'entité parente puis les colonnes mutables de l'enfant
     *
     * Effectue un rollback et relance l'exception si une erreur PDO survient.
     *
     * @param E $entity Entité contenant les nouvelles valeurs.
     *
     * @return void
     *
     * @throws PDOException Si la mise à jour parente ou enfant échoue.
     */
    public function update(Entity $entity): void
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        try {
            $pdo->beginTransaction();

            parent::update($entity);

            $rawMutableChildColumns = $this->getChildMutableColumns();
            if (!empty($rawMutableChildColumns)) {
                $setClauses = array_map(fn($col) => "{$col} = :{$col}", $rawMutableChildColumns);
                $setRequest = implode(', ', $setClauses);

                $sql = "UPDATE {$this->getChildEntityName()} SET $setRequest WHERE {$this->getChildPrimaryKeyName()} = :key";
                $stmt = $pdo->prepare($sql);

                $data = array_merge(
                    $this->formatMutableChildData($entity),
                    ['key' => $this->getEntityPrimaryKey($entity)]
                );

                $this->bindValues($data, $stmt);
                $stmt->execute();
            }

            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Recherche une entité unique portant la clé indiquée sur l'alias de table spécifié.
     *
     * @param string $keyName Nom de la colonne de recherche.
     * @param int|string $value Valeur recherchée.
     * @param string $alias Alias de table cible (`'p'` ou `'c'`, par défaut `'c'`).
     *
     * @return E
     *
     * @throws Exception Si aucun enregistrement ne correspond.
     */
    protected function findByKey(string $keyName, int|string $value, string $alias = 'c'): Entity
    {
        $statement = $this->find($alias, $keyName, $value);

        $entity = $statement->fetch(PDO::FETCH_ASSOC);
        if ($entity === false) {
            throw new Exception("{$this->getChildEntityName()} avec $value n'existe pas");
        }

        return $this->create($entity);
    }

    /**
     * Retourne le nom de la colonne clé primaire de la table enfant.
     *
     * @return string
     */
    abstract protected function getChildPrimaryKeyName(): string;

    /**
     * Retourne le nom de la table enfant en base de données.
     *
     * @return string
     */
    abstract protected function getChildEntityName(): string;

    /**
     * Retourne la liste des colonnes de la table enfant.
     *
     * @return list<string>
     */
    abstract protected function getChildColumns(): array;

    /**
     * Retourne la liste des colonnes mutables de la table enfant lors d'un `UPDATE`.
     *
     * @return list<string>
     */
    abstract protected function getChildMutableColumns(): array;

    /**
     * Retourne la condition de jointure SQL entre l'alias parent `p` et l'alias enfant `c`.
     *
     * @return string
     */
    abstract protected function getJoinCondition(): string;

    /**
     * Formate les données de l'entité pour l'insertion dans la table enfant.
     *
     * @param E $entity Entité source.
     *
     * @return array<string, mixed>
     */
    abstract protected function formatChildData(Entity $entity): array;

    /**
     * Formate les données mutables de l'entité pour la mise à jour de la table enfant.
     *
     * @param E $entity Entité source.
     *
     * @return array<string, mixed>
     */
    abstract protected function formatMutableChildData(Entity $entity): array;

    /**
     * Préfixe les colonnes d'une table par son alias et alias la clé primaire pour éviter les collisions.
     *
     * @param string $alias Alias SQL (`'p'` ou `'c'`).
     * @param list<string> $columns Colonnes de la table.
     * @param string $idAlias Alias de sortie pour la clé primaire.
     *
     * @return list<string>
     */
    private function getPrefixedColumns(string $alias, array $columns, string $idAlias): array
    {
        return array_map(function ($col) use ($alias, $idAlias) {
            if ($col === $this->getPrimaryKeyName()) {
                return "{$alias}.{$this->getPrimaryKeyName()} AS {$idAlias}";
            }
            return "{$alias}." . $col;
        }, $columns);
    }

    /**
     * Exécute une requête de sélection jointe filtrée sur `$alias.$keyName = :key`.
     *
     * @param string $alias Alias de table cible (`'p'` ou `'c'`).
     * @param string $keyName Nom de la colonne de filtrage.
     * @param int|string $value Valeur liée au paramètre `:key`.
     *
     * @return PDOStatement|false
     */
    protected function find(string $alias, string $keyName, int|string $value): PDOStatement|false
    {
        $parentColumns = $this->getPrefixedColumns('p', $this->getColumns(), 'parent_id');
        $childColumns = $this->getPrefixedColumns('c', $this->getChildColumns(), 'child_id');

        $columns = implode(', ', array_merge($parentColumns, $childColumns));

        $sql = "SELECT $columns FROM {$this->getEntityName()} p
                JOIN {$this->getChildEntityName()} c
                ON {$this->getJoinCondition()}
                WHERE $alias.$keyName = :key";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->bindValue(':key', $value);
        $statement->execute();
        return $statement;
    }
}