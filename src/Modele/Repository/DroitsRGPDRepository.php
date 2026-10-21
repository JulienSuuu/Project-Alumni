<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\DroitRGPD;
use WebApp\Modele\DataObject\Entity;
use Exception;
use WebApp\Modele\DataObject\Utilisateur;

class DroitsRGPDRepository
{

    public static function enregistrerDroits(DroitRGPD $droits): void
    {
        $droitsJSON = json_encode($droits->getDroits());
        $sql = "UPDATE utilisateur SET rgpd=:droitsTag WHERE id=:idUtilisateurTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = [
            "droitsTag" => $droitsJSON,
            "idUtilisateurTag" => $droits->getIdUtilisateur()
        ];
        $pdoStatement->execute($values);

    }

    public static function aSesDroits(string $idUtilisateur): bool
    {
        $sql = "SELECT 1 FROM utilisateur WHERE id = :id AND rgpd is not null";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        $req->execute(['id' => $idUtilisateur]);

        return $req->fetchColumn() > 0;
    }
}