<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\Utilisateur;

class UtilisateurRepository
{
	public static function sauvegarder(Utilisateur $utilisateur): void{
		$sql = "INSERT INTO utilisateur(
                        mail, nom, 
                        prenom, dateNaissance, 
                        departement, diplome, 
                        parcours, anneeObtention, 
                        numeroEtudiant
                        ) VALUES (
                        :mail, :nom, 
                        :prenom, :dateNaissance, 
                		:departement, :diplome, 
                        :parcours, :anneeObtention, 
                        :numeroEtudiant)";
		$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
		$values = [
			"mail" => $utilisateur->getMail(),
			"nom" => $utilisateur->getNom(),
			"prenom" => $utilisateur->getPrenom(),
			"dateNaissance" => $utilisateur->getDateNaissance(),
			"departement" => $utilisateur->getDepartement(),
			"diplome" => $utilisateur->getDiplome(),
			"parcours" => $utilisateur->getParcours(),
			"anneObtention" => $utilisateur->getAnneeObtention(),
			"numeroEtudiant" => $utilisateur->getNumeroEtudiant()
		];
		$pdoStatement->execute($values);
	}
}