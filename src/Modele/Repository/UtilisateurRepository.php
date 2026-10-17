<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\Repository\ConnexionBaseDeDonnees;
use WebApp\Modele\DataObject\Utilisateur;

class UtilisateurRepository
{
	public static function sauvegarder(Utilisateur $utilisateur): void
	{
		$sql = "INSERT INTO utilisateur(
                        id,nom, 
                        prenom, dateNaissance, 
                        mail, motDePasse
                        ) VALUES (
                        :id, :nom, 
                        :prenom, :dateNaissance,
                    	:mail, :motDePasse  
                        )";
		$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
		$values = [
			"id" => $utilisateur->getId(),
			"mail" => $utilisateur->getMail(),
			"nom" => $utilisateur->getNom(),
			"prenom" => $utilisateur->getPrenom(),
			"dateNaissance" => $utilisateur->getDateNaissance(),
			"motDePasse" => $utilisateur->getMotDePasse()
		];
		$pdoStatement->execute($values);
	}

	public static function modifierParUtilisateur(Utilisateur $utilisateur): void
	{
		$sql = "UPDATE utilisateur
				SET nom = :nom, prenom = :prenom, dateNaissance = :dateNaissance, mail = :mail, motDePasse = :motDePasse 
				WHERE id = :id";
		$pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
		$values = [
			"id" => $utilisateur->getId(),
			"nom" => $utilisateur->getNom(),
			"prenom" => $utilisateur->getPrenom(),
			"dateNaissance" => $utilisateur->getDateNaissance(),
			"mail" => $utilisateur->getMail(),
			"motDePasse" => $utilisateur->getMotDePasse()
		];
		throw_if(!$pdoStatement->execute($values), new \Exception("Requête invalide"));
	}

	/**
	 * @param array $values représente toutes les valeurs que vous voulez modifier,
	 * avec en clé la clé correspondante de la table utilisateur, et idem pour la valeur.
	 * Bug possible : la requête fait un truc du style "SET id = :id WHERE id = :id" et
	 * jsp si c légal
	 */
	public static function modifierParEntree(array $values): void
	{
        $sql = "UPDATE utilisateur SET "; //On set le début de la commande SQL
        $keys = array_keys($values);
        //On crée la suite de manière dynamique avec chaque clé du tableau $values
        foreach ($keys as $key) {
            $sql = $sql . $key . " = :" . $key . ", ";
        }
        $sql = substr($sql, 0, -1); //On retire la virgule en trop
        $sql = $sql . " WHERE id = :id"; //On rajoute la fin de la requête

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        throw_if(!$pdoStatement->execute($values), new \Exception("Requête invalide"));
	}

    /**
     * @throws \Exception
     */
    public static function findUtilisateurByEmail(string $email): Utilisateur
    {
        $sql = "SELECT * FROM utilisateur WHERE email = :email";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = ["email" => $email];
        if (!$pdoStatement->execute($values)) {
            throw new \Exception("Erreur lors de la lecture en base de données");
        }
        $utilisateur = $pdoStatement->fetch(\PDO::FETCH_ASSOC);
        if ($utilisateur === false) {
            throw new \Exception("Votre compte n'existe pas");
        }
        return Utilisateur::creeParBaseDeDonnees($utilisateur);
    }

    public static function supprimerUnUtilisateur(Utilisateur $utilisateur): void {
        $sql="DELETE FROM utilisateur WHERE id = :id";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            "id" => $utilisateur->getId()
        ];
        $pdoStatement->execute($values);
    }

}