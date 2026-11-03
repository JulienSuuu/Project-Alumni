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
 * @template-extends JoinableRepository<E>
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
     * @param int $page
     * @param string $id
     * @param int $parPage
     * @return array
     */
    public static function getPage(int $page, string $id, int $parPage = 10): array
    {
        $offset = ($page - 1) * $parPage;

        $pdo = ConnexionBaseDeDonnees::getPdo();

        $sql = "SELECT * FROM utilisateur where id != :id LIMIT :parPage OFFSET :offset";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':parPage', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getTotalUtilisateurs(): int
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $stmt = $pdo->query("SELECT COUNT(*) FROM utilisateur");
        return (int) $stmt->fetchColumn();
    }


    public static function findRole(string $id) : Role {
        $sql = "SELECT roleutilisateur FROM utilisateur WHERE id = :id";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['id' => $id]);
        $value = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        return Role::tryFrom($value["roleutilisateur"]);
    }



    /**
     * @return E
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
            "email",
            "motdepasse",
            "numtelephone",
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
            "email" => $entity->getEmail(),
            "motdepasse" => $entity->getMotdepasse(),
            "numtelephone"=> $entity->getNumeroTelephone(),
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
            "nom" => $entity->getNom(),
            "prenom" => $entity->getPrenom(),
            "email" => $entity->getEmail(),
            "motdepasse" => $entity->getMotdepasse(),
            "numtelephone"=> $entity->getNumeroTelephone(),
            "photoprofil"=> $entity->getPhotoProfil(),
        ];
    }
}