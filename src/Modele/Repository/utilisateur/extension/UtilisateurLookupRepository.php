<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

#[Repository]
class UtilisateurLookupRepository
{
    public function findRole(string $id) : ?Role {
        $sql = "SELECT roleutilisateur FROM utilisateur WHERE id = :id";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['id' => $id]);
        $value = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($value === false) return null;
        return Role::tryFrom($value["roleutilisateur"]);
    }

    public function getTotalUtilisateurs(): int
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $stmt = $pdo->query("SELECT COUNT(*) FROM utilisateur");
        return (int) $stmt->fetchColumn();
    }

    /**
     * @param int $page
     * @param string $id
     * @param int $parPage
     * @return UtilisateurData[]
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