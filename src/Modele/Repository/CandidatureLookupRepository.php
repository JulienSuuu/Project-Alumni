<?php

namespace WebApp\Modele\Repository;

use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

/**
 * Classe utilitaire de la table candidature, portant sur la recherche {@link CandidatureRepository}
 */
#[Repository]
class CandidatureLookupRepository
{
    /**
     * @return int le nombre de candidatures
     */
	public function getTotalCandidatures(): int
	{
		$pdo = ConnexionBaseDeDonnees::getPdo();
		$stmt = $pdo->query("SELECT COUNT(*) FROM candidature");
		return (int) $stmt->fetchColumn();
	}

	/**
     * <p>Recherche les candidature selon le nombre choisit par page et la page courante</p>
	 * @param int $page page courante
	 * @param int $parPage le nombre par page
	 * @return array les candidatures dans la borne
	 */
	public function getPage(int $page, int $parPage = 10): array
	{
		$offset = ($page - 1) * $parPage;

		$pdo = ConnexionBaseDeDonnees::getPdo();

		$sql = "SELECT * FROM candidature LIMIT :parPage OFFSET :offset";
		$stmt = $pdo->prepare($sql);

		$stmt->bindValue(':parPage', $parPage, PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

		$stmt->execute();

		$candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);
		$result = [];

		foreach ($candidatures as $candidature) {
			$result[] = new CandidatureDTO(
				$candidature['nomcandidat'],
			    $candidature['prenomcandidat'],
				$candidature['emailcandidat'],
				$candidature['datenaissancecandidat'],
				$candidature['numetudiantcandidat'],
				$candidature['anneeobtentiondiplome'],
				$candidature['datedepot'],
				$candidature['datecloturation'],
				$candidature['token'],
				$candidature['diplomecandidat'],
				$candidature['parcourscandidat'],
                $candidature['nonce'],
                $candidature['est_verifie'],
				$this->etatFromString($candidature['etat']),
				$candidature['id'],
				);
		}
		return $result;
	}

    /**
     *
     * @param string $etat
     * @return EtatCandidature|null
     */
	private function etatFromString(string $etat): ?EtatCandidature{
		switch ($etat) {
			default: return null;
			case 'refusée' : return EtatCandidature::REFUSE;
			case 'acceptée' : return EtatCandidature::ACCEPTE;
			case 'en attente' : return EtatCandidature::ATTENTE;
			case 'doublon' : return EtatCandidature::Doublon;
		}
	}
}