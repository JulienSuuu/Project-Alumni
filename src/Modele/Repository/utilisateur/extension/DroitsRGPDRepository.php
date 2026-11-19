<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\utilisateur\extension\DroitRGPD;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
/**
 * Classe utilitaire de la table utilisateur portant sur les rgpd
 */
#[Repository]

class DroitsRGPDRepository
{

    /**
     * <p>Enregistre les droits rgpd de l'utilisateur</p>
     * @param DroitRGPD $droits
     * @return void
     */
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

    /**
     * <p>Vérifie si l'utilisateur a déja enregistré ses droit au moins une fois {not null}</p>
     * @param string $idUtilisateur
     * @return bool
     */
    public function aSesDroits(string $idUtilisateur): bool
    {
        $sql = "SELECT 1 FROM utilisateur WHERE id = :id AND rgpd is not null";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        $req->execute(['id' => $idUtilisateur]);

        return $req->fetchColumn() > 0;
    }
}