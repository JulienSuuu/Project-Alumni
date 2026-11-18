<?php

namespace WebApp\Modele\Repository;

use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

#[Repository]
class CandidatureLookupRepository
{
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

        return (int)$stmt->fetchColumn();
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
            $numetudiant = is_null($candidature['numetudiantcandidat']) ? null : (int)$candidature['numetudiantcandidat'];
            $result[] = new CandidatureDTO(
                $candidature['nomcandidat'],
                $candidature['prenomcandidat'],
                $candidature['emailcandidat'],
                $candidature['datenaissancecandidat'],
                $numetudiant,
                $candidature['anneeobtentiondiplome'],
                $candidature['datedepot'],
                $candidature['datecloturation'],
                $candidature['token'],
                $candidature['diplomecandidat'],
                $candidature['parcourscandidat'],
                $candidature['nonce'] ?? null,
                (bool)($candidature['est_verifie'] ?? false),
                $this->etatFromString($candidature['etat']) ?? EtatCandidature::ATTENTE,
                (int)$candidature['id']
            );
        }

        return $result;
    }

    private function etatFromString(string $etat): ?EtatCandidature
    {
        return match ($etat) {
            'refusée' => EtatCandidature::REFUSE,
            'acceptée' => EtatCandidature::ACCEPTE,
            'en attente' => EtatCandidature::ATTENTE,
            'doublon' => EtatCandidature::Doublon,
            default => null,
        };
    }
}