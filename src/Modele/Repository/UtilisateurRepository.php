<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\Repository\ConnexionBaseDeDonnees;
use WebApp\Modele\DataObject\Utilisateur;

class UtilisateurRepository
{
	public static function sauvegarder(Utilisateur $utilisateur): void
	{
        //TODO rajouter le mot de passe
		$sql = "INSERT INTO utilisateur(
                        id,nom, 
                        prenom, dateNaissance, 
                        mail
                        ) VALUES (
                        :id, :nom, 
                        :prenom, :dateNaissance,
                    	:mail
                        )";
		$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
		$values = [
			"id" => $utilisateur->getId(),
			"mail" => $utilisateur->getMail(),
			"nom" => $utilisateur->getNom(),
			"prenom" => $utilisateur->getPrenom(),
			"dateNaissance" => $utilisateur->getDateNaissance(),
		];
		$pdoStatement->execute($values);
	}

	public static function modifierParUtilisateur(Utilisateur $utilisateur): void
	{
		$sql = "UPDATE utilisateur
				SET nom = :nom, prenom = :prenom, dateNaissance = :dateNaissance, mail = :mail
				WHERE id = :id";
		$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
		$values = [
			"id" => $utilisateur->getId(),
			"nom" => $utilisateur->getNom(),
			"prenom" => $utilisateur->getPrenom(),
			"dateNaissance" => $utilisateur->getDateNaissance(),
			"mail" => $utilisateur->getMail()
		];
		$pdoStatement->execute($values);
	}
	/**
	 * @param array $valeurs représente toutes les valeurs que vous voulez modifier,
	 * avec en clé la clé correspondante de la table utilisateur, et idem pour la valeur.
	 */
	public static function modifierParEntree(array $valeurs): void
	{
		
	}

    /**
     * @throws \Exception
     */
    static function findUtilisateurByEmail(string $email): Utilisateur{
        $sql = "SELECT * FROM utilisateur WHERE mail = :email";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = ["mail" => $email];
        $pdoStatement->execute($values) ?? throw new \Exception("erreur base de données");
        $utilisateur = $pdoStatement->fetch();

        if($utilisateur === false){
            return throw new \Exception("votre compte n'existe pas");
        }

        return Utilisateur::creeParBaseDeDonnees($utilisateur);
    }
}