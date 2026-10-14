<?php

namespace WebApp\Modele\Repository;

use Random\RandomException;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\CandidatureDTO;
use WebApp\Modele\DataObject\EtatCandidature;
use WebApp\Modele\DataObject\Parcours;

class CandidatureRepository
{

    public static function sauvegarder(CandidatureDTO $candidatureDTO){
        $sql = "INSERT INTO candidature VALUES (:id, :nom, :prenom, :mail, :dateNaissance, :numEtudiant, :anneeObtention, :tokenAccess, :etat)";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);

        $req->execute([
            "id" => $candidatureDTO->id,
            "nom" => $candidatureDTO->nomCandidat,
            "prenom" => $candidatureDTO->prenomCandidat,
            "mail" => $candidatureDTO->email,
            "dateNaissance" => $candidatureDTO->dateNaissance->format('Y-m-d'),
            "numEtudiant" => $candidatureDTO->numEtudiant,
            "anneeObtention" => $candidatureDTO->anneeObtention->format('Y'),
            "tokenAccess" => $candidatureDTO->tokenAccess,
            "etat" => $candidatureDTO->etat->value
        ]);
    }

    /**
     * @throws \Exception
     */
    public static function findByTokenAccess(string $tokenAccess) : CandidatureDTO{
        $sql = "SELECT * FROM candidature WHERE tokenAccess = :tokenAccess";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        if(!$req->execute(["tokenAccess" => $tokenAccess])) throw new \Exception("une erreur est survenue");
        $donnees = $req->fetch();
        if(!$donnees) throw new \Exception("aucune candidature n'a été enregistré avec ce token");
        return self::construireDepuisDB($donnees);
    }


    /**
     * @throws \Exception
     */
    private static function construireDepuisDB(array $donnees) : CandidatureDTO
    {
        $parcours = self::findParcoursByPrimaryKey($donnees["parcours"]) ?? throw new \Exception("une erreur est survenue");
        $etat = EtatCandidature::tryFrom($donnees["etat"]);

        return new CandidatureDTO(
            $donnees["id"],
            $donnees["nom"],
            $donnees["prenom"],
            $donnees["mail"],
            $donnees["dateNaissance"],
            $donnees["numEtudiant"],
            $donnees["anneeObtention"],
            $donnees["tokenAccess"],
            $donnees["diplome"],
            $parcours,
            $etat
        );
    }


    /**
     * @throws \Exception
     */
    public static function findParcoursByPrimaryKey(string $name) : Parcours
    {
        $sql = "SELECT * FROM parcours WHERE name = :name";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        $req->execute(["name" => $name]);
        $donnees = $req->fetch();

        if(!$donnees) throw new \Exception("une erreur est survenue");
        return new Parcours($donnees["name"], $donnees["departement"]);
    }




}