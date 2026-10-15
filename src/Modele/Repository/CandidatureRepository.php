<?php

namespace WebApp\Modele\Repository;

use Exception;
use WebApp\Modele\DataObject\CandidatureDTO;
use WebApp\Modele\DataObject\Entity;
use WebApp\Modele\DataObject\EtatCandidature;
use WebApp\Modele\DataObject\Parcours;

/**
 * @template-extends Repository<CandidatureDTO>
 */
class CandidatureRepository extends Repository
{

    public static function sauvegarder(CandidatureDTO $candidatureDTO){
        $sql = "INSERT INTO candidature (
            nomcandidat, 
            prenomcandidat, 
            emailcandidat, 
            datenaissancecandidat, 
            numetudiantcandidat, 
            anneeobtentiondiplome, 
            datedepot, 
            datecloturation, 
            etat, 
            diplomecandidat, 
            parcourscandidat, 
            token
        )
        VALUES (
            :nom, 
            :prenom, 
            :mail, 
            :dateNaissance, 
            :numEtudiant, 
            :anneeObtention, 
            :dateDepot, 
            :dateCloturation, 
            :etat, 
            :diplome, 
            :parcours, 
            :token
        );";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);

        $req->execute([
            "nom" => $candidatureDTO->nomCandidat,
            "prenom" => $candidatureDTO->prenomCandidat,
            "mail" => $candidatureDTO->email,
            "dateNaissance" => $candidatureDTO->dateNaissance->format('Y-m-d'),
            "numEtudiant" => $candidatureDTO->numEtudiant,
            "anneeObtention" => $candidatureDTO->anneeObtention->format('Y'),
            "etat" => $candidatureDTO->etat->value,
            "token" => $candidatureDTO->tokenAccess,
            "dateDepot" => $candidatureDTO->dateDepot->format('Y-m-d'),
            "dateCloturation" => $candidatureDTO->dateCloturation?->format('Y-m-d'),
            "diplome" => $candidatureDTO->diplome,
            "parcours" => $candidatureDTO->parcours->name,
        ]);
    }

    /**
     * @throws Exception
     */
    public static function findByTokenAccess(string $tokenAccess) : CandidatureDTO{
        $sql = "SELECT * FROM candidature WHERE token = :tokenAccess";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        if(!$req->execute(["tokenAccess" => $tokenAccess])) throw new Exception("une erreur est survenue");
        $donnees = $req->fetch();
        if(!$donnees) throw new Exception("aucune candidature n'a été enregistré avec ce token");
        return self::construireDepuisDB($donnees);
    }


    /**
     * @throws Exception
     */
    private static function construireDepuisDB(array $donnees) : CandidatureDTO
    {
        $parcours = self::findParcoursByPrimaryKey($donnees["parcourscandidat"]) ?? throw new Exception("une erreur est survenue");
        $etat = EtatCandidature::tryFrom($donnees["etat"]);

        return new CandidatureDTO(
            $donnees["nomcandidat"],
            $donnees["prenomcandidat"],
            $donnees["emailcandidat"],
            $donnees["datenaissancecandidat"],
            $donnees["numetudiantcandidat"],
            $donnees["anneeobtentiondiplome"],
            $donnees["datedepot"],
            $donnees["datecloturation"],
            $donnees["token"],
            $donnees["diplomecandidat"],
            $parcours,
            $etat,
            $donnees["id"]
        );
    }


    /**
     * @throws Exception
     */
    public static function findParcoursByPrimaryKey(string $name) : Parcours
    {
        $sql = "SELECT * FROM parcours WHERE nomparcours = :name";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        $req->execute(["name" => $name]);
        $donnees = $req->fetch();

        if(!$donnees) throw new Exception("une erreur est survenue");
        return new Parcours($donnees["nomparcours"], $donnees["nomdepartement"]);
    }


    /**
     *
     * @throws Exception
     * @return CandidatureDTO
     */
    protected function create(array $data): Entity
    {
        $etat = EtatCandidature::tryFrom($data['etat']) ?? EtatCandidature::ATTENTE;

        return new CandidatureDTO(
            $data["nomcandidat"],
            $data["prenomcandidat"],
            $data["emailcandidat"],
            $data["datenaissancecandidat"],
            $data["numetudiantcandidat"],
            $data["anneeobtentiondiplome"],
            $data["datedepot"],
            $data["datecloturation"],
            $data["token"],
            $data["diplomecandidat"],
            $data["nomparcours"],
            $etat,
            $data["id"]
        );
    }

    protected function getEntityName(): string
    {
        return "candidature";
    }

    protected function getPrimaryKeyName(): string
    {
        return "id";
    }

    protected function getColumns(): array
    {
        return [
            "nomcandidat",
            "prenomcandidat",
            "emailcandidat",
            "datenaissancecandidat",
            "numetudiantcandidat",
            "anneeobtentiondiplome",
            "datedepot",
            "datecloturation",
            "token",
            "diplomecandidat",
            "nomparcours",
            "etat",
        ];
    }

    protected function getMutableColumns(): array
    {
        return [
            "datecloturation",
            "etat"
        ];
    }

    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->id;
    }

    protected function formatData(Entity $entity): array
    {
        return [
            "nomcandidat" => $entity->nomCandidat,
            "prenomcandidat"=> $entity->prenomCandidat,
            "emailcandidat"=> $entity->email,
            "datenaissancecandidat"=> $entity->formatDateNaissance("Y-m-d"),
            "numetudiantcandidat"=> $entity->numEtudiant,
            "anneeobtentiondiplome"=> $entity->anneeObtention->format("Y"),
            "datedepot"=> $entity->formatDateDepot("Y-m-d"),
            "datecloturation"=> $entity->formatDateCloturation("Y-m-d"),
            "token"=> $entity->tokenAccess,
            "diplomecandidat"=> $entity->diplome,
            "nomparcours"=> $entity->,
            "etat"=> $entity->,

            ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        // TODO: Implement formatMutableData() method.
    }
}