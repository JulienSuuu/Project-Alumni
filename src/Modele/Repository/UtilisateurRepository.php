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
        return $this->findByKey("email", $email, 'p');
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
        return [
            "id",
            "nom",
            "prenom",
            "datenaissance",
            "email",
            "motdepasse",
            "nomusage",
            "numtelephone",
            "emailsecondaire",
            "photoprofil",
            "roleutilisateur",
            "etatu"
        ];
    }

    protected function getMutableColumns(): array
    {
        return [
            "nom",
            "prenom",
            "email",
            "motdepasse",
            "nomusage",
            "numtelephone",
            "emailsecondaire",
            "photoprofil"
        ];
    }

    /**
     * @param E $entity
     * @return int|string
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->id;
    }

    /**
     * @param E $entity
     * @return array
     */
    protected function formatData(Entity $entity): array
    {
        return [
            "id" => $entity->id,
            "nom" => $entity->getNom(),
            "prenom" => $entity->getPrenom(),
            "datenaissance" => $entity->getDatenaissance()->format('Y-m-d'),
            "email" => $entity->getEmail(),
            "motdepasse" => $entity->getMotdepasse(),
            "nomusage" => $entity->getNomusage(),
            "numtelephone"=> $entity->getNumeroTelephone(),
            "emailsecondaire"=> $entity->getEmailSecondaire(),
            "photoprofil"=> $entity->getPhotoProfil(),
            "roleutilisateur"=>$entity->getRole()->value,
            "etatu"=> $entity->getEtat()->value,
        ];
    }

    /**
     * @param E $entity
     * @return array
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            "id" => $entity->id,
            "nom" => $entity->getNom(),
            "prenom" => $entity->getPrenom(),
            "datenaissance" => $entity->getDatenaissance()->format('Y-m-d'),
            "email" => $entity->getEmail(),
            "motdepasse" => $entity->getMotdepasse(),
            "nomusage" => $entity->getNomusage(),
            "numtelephone"=> $entity->getNumeroTelephone(),
            "emailsecondaire"=> $entity->getEmailSecondaire(),
            "photoprofil"=> $entity->getPhotoProfil(),
        ];
    }
}