<?php

namespace WebApp\Modele\Repository;

use Exception;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\Repository\base\Repository;

/**
 * Repository portant sur la table Candidature
 * @template-extends Repository<CandidatureDTO>
 */
#[\WebApp\Attributes\component\Repository]
class CandidatureRepository extends Repository
{
    /**
     * Recherche la candidature enregistrè à ce token
     * @return CandidatureDTO
     * @throws Exception
     */
    public function findByTokenAccess(string $tokenAccess) : Entity{
        return $this->findByKey("token", $tokenAccess);
    }



    /**
     *
     * @throws Exception
     * @return CandidatureDTO
     */
    protected function create(array $data): Entity
    {
        $etat = EtatCandidature::tryFrom($data['etat']) ?? EtatCandidature::ATTENTE;
        $numetudiant = is_null($data["numetudiantcandidat"]) ? null : (int) $data["numetudiantcandidat"];
        return new CandidatureDTO(
            $data["nomcandidat"],
            $data["prenomcandidat"],
            $data["emailcandidat"],
            $data["datenaissancecandidat"],
            $numetudiant,
            $data["anneeobtentiondiplome"],
            $data["datedepot"],
            $data["datecloturation"],
            $data["token"],
            $data["diplomecandidat"],
            $data["parcourscandidat"],
            $data["nonce"],
            (bool) $data["est_verifie"],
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
            "parcourscandidat",
            "etat",
            "nonce",
            "est_verifie",

        ];
    }

    protected function getMutableColumns(): array
    {
        return [
            "datecloturation",
            "etat",
            "nonce",
            "est_verifie"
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
            "parcourscandidat"=> $entity->nomparcours,
            "etat"=> $entity->getEtat()->value,
            "nonce"=>$entity->getNonce(),
            "est_verifie"=>$entity->isEstVerifie(),

            ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        return [
            "datecloturation"=> $entity->formatDateCloturation("Y-m-d"),
            "etat"=> $entity->getEtat()->value,
            "nonce"=> $entity->getNonce(),
            "est_verifie"=> $entity->isEstVerifie(),
        ];
    }

    /**
     * @throws Exception
     */
    public function findByNonce(string $nonce) : Entity{
        return $this->findByKey("nonce", $nonce);
    }
}