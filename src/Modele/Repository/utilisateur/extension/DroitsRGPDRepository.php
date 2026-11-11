<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\utilisateur\extension\DroitRGPD;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

#[Repository]
class DroitsRGPDRepository
{

    public function enregistrerDroits(DroitRGPD $droits): void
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

    public function aSesDroits(string $idUtilisateur): bool
    {
        $sql = "SELECT 1 FROM utilisateur WHERE id = :id AND rgpd is not null";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        $req->execute(['id' => $idUtilisateur]);

        return $req->fetchColumn() > 0;
    }
}