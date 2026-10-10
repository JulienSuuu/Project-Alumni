<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\Repository\ConnexionBaseDeDonnees;
use WebApp\Modele\DataObject\Utilisateur;

class UtilisateurRepository
{
	public static function sauvegarder(Utilisateur $utilisateur): void{
		$sql = "INSERT INTO utilisateur(
                        mail, nom, 
                        prenom, dateNaissance 
                        ) VALUES (
                        :mail, :nom, 
                        :prenom, :dateNaissance
                        )";
		$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
		$values = [
			"mail" => $utilisateur->getMail(),
			"nom" => $utilisateur->getNom(),
			"prenom" => $utilisateur->getPrenom(),
			"dateNaissance" => $utilisateur->getDateNaissance(),
		];
		$pdoStatement->execute($values);
	}
}