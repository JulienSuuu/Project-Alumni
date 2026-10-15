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
    /**
     * Recherche la candidature enregistrè à ce token
     * @throws Exception
     */
    public function findByTokenAccess(string $tokenAccess) : CandidatureDTO{
        $sql = "SELECT * FROM {$this->getEntityName()} WHERE token = :tokenAccess";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        if(!$req->execute(["tokenAccess" => $tokenAccess])) throw new Exception("une erreur est survenue");
        $donnees = $req->fetch();
        if(!$donnees) throw new Exception("aucune candidature n'a été enregistré avec ce token");
        return $this->create($donnees);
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
            "nomparcours"=> $entity->nomparcours,
            "etat"=> $entity->getEtat()->value,
            ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        return [
            "datecloturation"=> $entity->formatDateCloturation("Y-m-d"),
            "etat"=> $entity->getEtat()->value,
        ];
    }
}