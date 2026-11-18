<?php

namespace WebApp\Modele\Repository;

use Exception;
use PDO;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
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
     * @return CandidatureDTO
     * @throws Exception
     */
    public function findByNonce(string $nonce) : Entity{
        return $this->findByKey("nonce", $nonce);
    }

    private function construireWhere(string $recherche, string $statut, array &$params): string
    {
        $conditions = [];

        if ($recherche !== '') {
            $conditions[] = "CONCAT_WS(' ', nomcandidat, prenomcandidat, emailcandidat, CAST(numetudiantcandidat AS TEXT)) ILIKE :recherche";
            $params[':recherche'] = '%' . $recherche . '%';
        }

        if ($statut !== '') {
            $conditions[] = "etat = :statut";
            $params[':statut'] = $statut;
        }

        return empty($conditions) ? '' : ' WHERE ' . implode(' AND ', $conditions);
    }

    public function getTotalCandidatures(string $recherche = '', string $statut = ''): int
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $params = [];
        $whereSql = $this->construireWhere($recherche, $statut, $params);

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM candidature" . $whereSql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function getPage(
        int $page,
        int $parPage = 10,
        string $recherche = '',
        string $statut = '',
        string $tri = 'date',
        string $ordre = 'DESC'
    ): array {
        $offset = ($page - 1) * $parPage;
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $params = [];
        $whereSql = $this->construireWhere($recherche, $statut, $params);

        $ordreSql = strtoupper($ordre) === 'ASC' ? 'ASC' : 'DESC';
        $orderBySql = match ($tri) {
            'candidat' => "ORDER BY LOWER(prenomcandidat) $ordreSql, LOWER(nomcandidat) $ordreSql",
            'cursus' => "ORDER BY LOWER(diplomecandidat) $ordreSql, LOWER(parcourscandidat) $ordreSql, anneeobtentiondiplome $ordreSql",
            'statut' => "ORDER BY etat $ordreSql, datedepot DESC",
            default => "ORDER BY datedepot $ordreSql, id $ordreSql"
        };

        $sql = "SELECT * FROM candidature $whereSql $orderBySql LIMIT :parPage OFFSET :offset";
        $stmt = $pdo->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':parPage', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $result = [];

        foreach ($candidatures as $candidature) {
            $result[] = $this->create($candidature);
        }
        return $result;
    }

	public function getCandidatureById(int|string $id): CandidatureDTO{
		$pdo = ConnexionBaseDeDonnees::getPdo();
		$sql = "SELECT * FROM candidature WHERE id = :id";
		$stmt = $pdo->prepare($sql);

		$stmt->bindValue(":id", $id, PDO::PARAM_INT);

		$stmt->execute();
		return $this->create($stmt->fetch(PDO::FETCH_ASSOC));
	}



}