<?php

namespace WebApp\Modele\Repository;

use Exception;
use PDOException;
use WebApp\Modele\DataObject\Entity;
use WebApp\Modele\DataObject\Utilisateur;

/**
 * @template E of Utilisateur
 * @template-extends Repository<E>
 */
abstract class UtilisateurRepository extends JoinableRepository
{
    /**
     * @throws PDOException
	 * @param array $values représente toutes les valeurs que vous voulez modifier,
	 * avec en clé la clé correspondante de la table utilisateur, et idem pour la valeur.
	 * Bug possible : la requête fait un truc du style "SET id = :id WHERE id = :id" et
	 * jsp si c légal
	 */
	public static function modifierParEntree(array $values): void
	{
        $sql = "UPDATE utilisateur SET ";
        $keys = array_keys($values);
        foreach ($keys as $key) {
            $sql = $sql . $key . " = :" . $key . ", ";
        }
        $sql = substr($sql, 0, -1);
        $sql = $sql . " WHERE id = :id";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($values);
	}

    /**
     * @return Utilisateur
     * @throws Exception
     */
    function findUtilisateurByEmail(string $email): Entity{
        return $this->findByKey("email", $email);
    }

    protected function getEntityName(): string
    {
        return "utilisateur";
    }

    protected function getPrimaryKeyName(): string
    {
        return "id";
    }

    protected function getColumns(): array
    {
        // TODO: Implement getColumns() method.
    }

    protected function getMutableColumns(): array
    {
        // TODO: Implement getMutableColumns() method.
    }

    /**
     * @param E $entity
     * @return int|string
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->id;
    }

    protected function formatData(Entity $entity): array
    {
        // TODO: Implement formatData() method.
    }

    protected function formatMutableData(Entity $entity): array
    {
        // TODO: Implement formatMutableData() method.
    }


    protected abstract function getChildEntityName(): string;
    protected abstract function getChildColumns(): array;


    private function getPrefixedColumns(string $alias, array $columns, string $idAlias): array
    {
        return array_map(function($col) use ($alias, $idAlias) {
            if ($col === 'id') {
                return "{$alias}.id AS {$idAlias}";
            }
            return "{$alias}." . $col;
        }, $columns);
    }

}