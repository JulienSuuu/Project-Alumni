<?php

namespace WebApp\Modele\Repository\publication;

use DateMalformedStringException;
use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderOffre;
use WebApp\Modele\DataObject\entity\publication\Offre;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\TypeOffre;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\builder\SqlQueryInterface;
use WebApp\Modele\Repository\config\EvenementQueryConfig;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;

/**
 * @extends PublicationRepository<Offre>
 */
#[Repository]
class OffreRepository extends PublicationRepository
{
    public function __construct(PaginatedLookupRepository $repository, EvenementQueryConfig $config)
    {
        parent::__construct($repository, $config);
    }

    protected function getChildEntityName(): string
    {
        return 'offres';
    }

    protected function getChildPrimaryKeyName(): string
    {
        return 'idoffre';
    }

    protected function getChildColumns(): array
    {
        return [
            'idoffre',
            'nomentrepriserecrutante',
            'localisation',
            'niveaurecherche',
            'motscles',
            'typeoffre',
            'idauteur',
        ];
    }

    protected function getChildMutableColumns(): array
    {
        return [
            'nomentrepriserecrutante',
            'localisation',
            'niveaurecherche',
            'motscles',
            'typeoffre',
            'idauteur',
        ];
    }

    protected function getJoinCondition(): string
    {
        return 'p.idpublication = c.idoffre';
    }

    /**
     * @param Offre $entity
     * @return array<string, mixed>
     */
    protected function formatChildData(Entity $entity): array
    {
        return [
            'idoffre'                 => $entity->getId(),
            'nomentrepriserecrutante' => $entity->getNomEntrepriseRecrutante(),
            'localisation'            => $entity->getLocalisation(),
            'niveaurecherche'         => $entity->getNiveauRecherche(),
            'motscles'                => $entity->getMotsCles(),
            'typeoffre'               => $entity->getTypeOffre()?->value,
            'idauteur'                => $entity->getIdCreateur(),
        ];
    }

    /**
     * @param Offre $entity
     * @return array<string, mixed>
     */
    protected function formatMutableChildData(Entity $entity): array
    {
        return [
            'nomentrepriserecrutante' => $entity->getNomEntrepriseRecrutante(),
            'localisation'            => $entity->getLocalisation(),
            'niveaurecherche'         => $entity->getNiveauRecherche(),
            'motscles'                => $entity->getMotsCles(),
            'typeoffre'               => $entity->getTypeOffre()?->value,
            'idauteur'                => $entity->getIdCreateur(),
        ];
    }

    /**
     * Enregistre la publication, l'offre et les départements ciblés (idempotent via `ON CONFLICT DO NOTHING`).
     *
     * @param Offre $entity
     */
    public function save(Entity $entity): bool
    {
        $saved = parent::save($entity);

        if ($saved && !empty($entity->getDepartements())) {
            $pdo = ConnexionBaseDeDonnees::getPdo();
            $sql = 'INSERT INTO cibler_departement_offre (idoffre, iddepartement)
                    VALUES (:idoffre, :iddepartement)
                    ON CONFLICT DO NOTHING';
            $stmt = $pdo->prepare($sql);

            foreach ($entity->getDepartements() as $codeDep) {
                $stmt->execute([
                    ':idoffre'       => $entity->getId(),
                    ':iddepartement' => $codeDep,
                ]);
            }
        }

        return $saved;
    }

    /**
     * Retourne des projections prêtes pour l'affichage (jointure auteur + départements),
     * filtrables par alumni.
     *
     * @return list<array<string, mixed>>
     */
    public function findAllByAlumni(?string $idAlumni = null): array
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $whereSql = '';
        $params = [];
        if ($idAlumni !== null && $idAlumni !== '') {
            $whereSql = 'WHERE o.idauteur = :idAlumni';
            $params[':idAlumni'] = $idAlumni;
        }

        $sql = "SELECT p.idpublication AS id,
                       p.titrepublication AS titre,
                       p.descriptionpublication AS description,
                       p.datepublication,
                       p.datedebut,
                       p.datefin,
                       p.dateexpiration,
                       CAST(p.etatpublication AS TEXT) AS etatpublication,
                       p.affiche,
                       o.nomentrepriserecrutante,
                       o.localisation,
                       o.niveaurecherche,
                       o.motscles,
                       CAST(o.typeoffre AS TEXT) AS typeoffre,
                       o.idauteur,
                       u.nom AS nom_auteur,
                       u.prenom AS prenom_auteur,
                       u.email AS email_auteur
                FROM publications p
                JOIN offres o ON p.idpublication = o.idoffre
                LEFT JOIN utilisateur u ON o.idauteur = u.id
                {$whereSql}
                ORDER BY p.datepublication DESC, p.idpublication DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) {
            return [];
        }

        $stmtDeps = $pdo->prepare('SELECT iddepartement FROM cibler_departement_offre WHERE idoffre = :idoffre');

        $resultats = [];
        foreach ($rows as $row) {
            $stmtDeps->execute([':idoffre' => $row['id']]);
            $deps = $stmtDeps->fetchAll(PDO::FETCH_COLUMN);

            $typeEnum = !empty($row['typeoffre']) ? TypeOffre::tryFrom((string)$row['typeoffre']) : null;
            $niveauLabel = match ((int)($row['niveaurecherche'] ?? 0)) {
                1       => 'BUT 1',
                2       => 'BUT 2',
                3       => 'BUT 3',
                4       => 'Diplômé',
                default => 'Non précisé',
            };

            $etatDb = (string)($row['etatpublication'] ?? 'actif');
            $etatAffiche = match ($etatDb) {
                EtatPublication::FERME->value   => 'clôturée',
                EtatPublication::CLOTURE->value => 'expirée',
                default                         => 'ouverte',
            };

            $auteurNom = trim(((string)($row['prenom_auteur'] ?? '')) . ' ' . ((string)($row['nom_auteur'] ?? '')));

            $resultats[] = [
                'id'                      => (string)$row['id'],
                'titre'                   => (string)$row['titre'],
                'type'                    => $typeEnum?->label() ?? ucfirst((string)($row['typeoffre'] ?? 'Offre')),
                'typeValue'               => (string)($row['typeoffre'] ?? ''),
                'etat'                    => $etatAffiche,
                'nomEntrepriseRecrutante' => (string)($row['nomentrepriserecrutante'] ?? ''),
                'localisation'            => (string)($row['localisation'] ?? ''),
                'niveauRecherche'         => $niveauLabel,
                'motsCles'                => (string)($row['motscles'] ?? ''),
                'datePublication'         => (string)($row['datepublication'] ?? ''),
                'dateDebut'               => (string)($row['datedebut'] ?? ''),
                'dateFin'                 => (string)($row['dateexpiration'] ?? ''),
                'contact'                 => (string)($row['email_auteur'] ?? 'Non renseigné'),
                'description'             => (string)($row['description'] ?? ''),
                'fichierPDF'              => $row['affiche'] ?? null,
                'departements'            => array_values(array_filter($deps)),
                'auteur'                  => $auteurNom !== '' ? $auteurNom : (string)($row['email_auteur'] ?? 'Alumni'),
            ];
        }

        return $resultats;
    }

    /**
     * Clôture l'offre (`EtatPublication::FERME`), en vérifiant l'auteur si `$idAlumni` est fourni.
     */
    public function archiverOffre(string $idOffre, ?string $idAlumni = null): bool
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        if ($idAlumni !== null && $idAlumni !== '') {
            $check = $pdo->prepare('SELECT 1 FROM offres WHERE idoffre = :idOffre AND idauteur = :idAlumni');
            $check->execute([':idOffre' => $idOffre, ':idAlumni' => $idAlumni]);
            if (!$check->fetchColumn()) {
                return false;
            }
        }

        $sql = 'UPDATE publications SET etatpublication = :etat WHERE idpublication = :idOffre';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':etat'    => EtatPublication::FERME->value,
            ':idOffre' => $idOffre,
        ]);
    }

    /**
     * @param array<string, mixed> $data
     * @throws DateMalformedStringException
     */
    protected function create(array $data): Entity
    {
        // TODO: ajouter injecteur alumni
        return new BuilderOffre()
            ->setDataFromDb($data)
            ->setNomEntrepriseRecrutante($data['nomentrepriserecrutante'] ?? null)
            ->setLocalisation($data['localisation'] ?? null)
            ->setNiveauRecherche(isset($data['niveaurecherche']) ? (int)$data['niveaurecherche'] : null)
            ->setMotsCles($data['motscles'] ?? null)
            ->setTypeOffre($data['typeoffre'] ?? null)
            ->build();
    }

    protected function customizeQueryBuilder(SqlQueryInterface $builder): SqlQueryInterface
    {
        return parent::customizeQueryBuilder($builder);
    }

    public function getConfig(): TableQueryConfigInterface&PaginatedConfigInterface
    {
        // TODO: Implement getConfig() method.
    }
}
