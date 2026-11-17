<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
/**
 * Classe utilitaire de la la table utilisateur portant sur l'accès aux données des utilisateurs
 */
#[Repository]
class UtilisateurLookupRepository
{
    /**
     * <p>Cherche le rôle associé à un utilisateur pour instancier ensuite la bonne classe {@see Utilisateur}</p>
     * @param string $id l'id de l'utilisateur
     * @return Role|null
     */
    public function findRole(string $id) : ?Role {
        $sql = "SELECT roleutilisateur FROM utilisateur WHERE id = :id";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['id' => $id]);
        $value = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($value === false) return null;
        return Role::tryFrom($value["roleutilisateur"]);
    }

    public function findIdByNonce(string $nonce) : ?string {
        $sql= "SELECT id FROM utilisateur WHERE nonce = :nonce";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['nonce' => $nonce]);
        $value = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($value === false) return null;
        return $value["id"];
    }



    /**
     * @return int le nombre total d'utilisateurs
     */
    public function getTotalUtilisateurs(): int
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $stmt = $pdo->query("SELECT COUNT(*) FROM utilisateur");
        return (int) $stmt->fetchColumn();
    }

    /**
     * <p>Récupère des utilisateurs selon le nombre d'utilisateur par page choisit à la page courante </p>
     * @param int $page la page courante (ramener à -1)
     * @param string $id l'utilisateur connecté à retiré de la liste
     * @param int $parPage le nombre d'utilisateur par page
     * @return UtilisateurData[] un wrapper des données
     */
    public function getPage(int $page, string $id, int $parPage = 10): array
    {
        $offset = ($page - 1) * $parPage;

        $pdo = ConnexionBaseDeDonnees::getPdo();

        $sql = "SELECT * FROM utilisateur where id != :id LIMIT :parPage OFFSET :offset";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':parPage', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id);

        $stmt->execute();


        return array_map(function ($element) {
            return new UtilisateurData($element);
        }, $stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}