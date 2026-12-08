<?php

namespace WebApp\Modele\Repository\utilisateur;

use Exception;
use PDO;
use PDOException;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\JoinableRepository;

/**
 * @template E of Utilisateur
 * @template-extends JoinableRepository<Utilisateur>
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
     * <p>Cherche l'utilisateur selon son email</p>
     * @return E l'utilisateur
     * @throws Exception
     */
    function findUtilisateurByEmail(string $email): Utilisateur{
        return $this->findByKey("email", $email, 'p');
    }

    /**
     * @throws Exception
     */
    public function findByNonce(string $nonce) : Entity{
        return $this->findByKey("nonce", $nonce);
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
            "email",
            "motdepasse",
            "numtelephone",
            "photoprofil",
            "roleutilisateur",
            "etatu",
            "nonce",
            "est_verifie",
        ];
    }

    protected function getMutableColumns(): array
    {
        return [
            "nom",
            "prenom",
            "email",
            "motdepasse",
            "numtelephone",
            "photoprofil",
            "roleutilisateur",
            "etatu",
            "nonce",
            "est_verifie",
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
            "email" => $entity->getEmail(),
            "motdepasse" => $entity->getMotdepasse(),
            "numtelephone"=> $entity->getNumeroTelephone(),
            "photoprofil"=> $entity->getPhotoProfil(),
            "roleutilisateur"=>$entity->getRole()->value,
            "etatu"=> $entity->getEtat()->value,
            "nonce"=> $entity->getNonce(),
            "est_verifie"=> $entity->IsEstVerifie(),
        ];
    }

    /**
     * @param E $entity
     * @return array
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            "nom" => $entity->getNom(),
            "prenom" => $entity->getPrenom(),
            "email" => $entity->getEmail(),
            "motdepasse" => $entity->getMotdepasse(),
            "numtelephone"=> $entity->getNumeroTelephone(),
            "photoprofil"=> $entity->getPhotoProfil(),
            "roleutilisateur"=>$entity->getRole()->value,
            "etatu"=> $entity->getEtat()->value,
            "nonce"=> $entity->getNonce(),
            "est_verifie"=> $entity->IsEstVerifie(),
        ];
    }

    /**
     * <p>Vérifie que le repository supporte le rôle associé (AdminSystem, Alumni...)</p>
     * @param Role $role
     * @return bool
     */
    abstract function supports(Role $role): bool;

    abstract function toArchive(string $idUtilisateur):bool;
}