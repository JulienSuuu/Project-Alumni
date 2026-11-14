<?php

namespace WebApp\Modele\Repository;

use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

#[Repository]
class CandidatureLookupRepository
{
	public function getTotalCandidatures(): int
	{
		$pdo = ConnexionBaseDeDonnees::getPdo();
		$stmt = $pdo->query("SELECT COUNT(*) FROM candidature");
		return (int) $stmt->fetchColumn();
	}

	/**
	 * @param int $page
	 * @param int $parPage
	 * @return array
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

		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}