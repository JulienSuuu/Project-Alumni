<?php

namespace WebApp\Modele\Repository;

use Exception;
use PDO;
use WebApp\Exceptions\DataNotFoundException;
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

    public function __construct(private ParcoursRepository $parcoursRepository)
    {
    }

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
            $data["id"],
            $this->parcoursRepository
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

    /**
     * @throws DataNotFoundException
     */
    public function findIfAlreadyExist(CandidatureDTO $dto) : bool{
        $array = [
            "nomcandidat" => $dto->nomCandidat,
            "prenomcandidat" => $dto->prenomCandidat,
            "emailcandidat" => $dto->email,
            "datenaissancecandidat" => $dto->formatDateNaissance("Y-m-d"),
            "numetudiantcandidat" =>$dto->numEtudiant,
            "anneeobtentiondiplome" => $dto->anneeObtention->format("Y"),
            "diplomecandidat" => $dto->diplome,
            "parcourscandidat" => $dto->nomparcours,
            "nomdepartement" => $dto->getParcours()?->nomDepartement ?? null
        ];

        $clauses = $this->where($array);

        $sql = "SElECT * FROM candidaturesavecdepartement $clauses";
        $statement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $this->bindValues($array, $statement);

        $statement->execute();

        if($statement->rowCount() > 0){
            throw new DataNotFoundException("La candidature existe déjà");
        }
        return false;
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


    private function where(array $where) : string{
        $whereClause = [];
        foreach ($where as $item => $value) {
            if(empty($value))continue;
            if($item === 'recherche'){
                $whereClause[] = "CONCAT_WS(' ', nomcandidat, prenomcandidat, emailcandidat, CAST(numetudiantcandidat AS TEXT)) ILIKE :recherche";
            }else {
                $whereClause[] = $item . " = :" . $item;
            }

        }
        return empty($whereClause) ? '' : "WHERE " . implode(' AND ', $whereClause);
    }

    public function getTotalCandidatures(array $clauses): int
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $whereSql = $this->where($clauses);
		$sql = "SELECT COUNT(*) AS total FROM candidaturesavecdepartement $whereSql";

        $stmt = $pdo->prepare($sql);
		foreach ($clauses as $clause => $value) {
			if(empty($value)) continue;
            if($clause === 'recherche'){
                $stmt->bindValue($clause,'%' . $value . '%');
                continue;
            }
			$stmt->bindValue($clause, $value);
		}
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function getPage(
        array $where,
        int $page,
        int $parPage = 10,
        string $tri = 'date',
        string $ordre = 'DESC',
    ): array {
        $offset = ($page - 1) * $parPage;
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $whereSql = $this->where($where);

        $ordreSql = strtoupper($ordre) === 'ASC' ? 'ASC' : 'DESC';
        $orderBySql = match ($tri) {
            'candidat' => "ORDER BY LOWER(prenomcandidat) $ordreSql, LOWER(nomcandidat) $ordreSql",
            'cursus' => "ORDER BY LOWER(diplomecandidat) $ordreSql, LOWER(parcourscandidat) $ordreSql, anneeobtentiondiplome $ordreSql",
            'statut' => "ORDER BY etat $ordreSql, datedepot DESC",
            default => "ORDER BY datedepot $ordreSql, id $ordreSql"
        };

        $sql = "SELECT * FROM candidaturesavecdepartement $whereSql $orderBySql LIMIT :parPage OFFSET :offset";

        $stmt = $pdo->prepare($sql);

        foreach ($where as $key => $val) {
            if(empty($val)) continue;
            if($key === 'recherche'){
                $stmt->bindValue($key, '%' . $val . '%');
                continue;
            }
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