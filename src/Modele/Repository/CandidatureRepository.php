<?php

namespace WebApp\Modele\Repository;

use Exception;
use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Attributes\Inject;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\base\PaginatedRepository;
use WebApp\Modele\Repository\cache\ParcoursCachedRepository;
use WebApp\Modele\Repository\config\CandidatureQueryConfig;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;

/**
 * Dépôt de la table `candidature`
 *
 * @extends PaginatedRepository<CandidatureDTO>
 */
#[Repository]
class CandidatureRepository extends PaginatedRepository
{
    public function __construct(
        #[Inject(ParcoursCachedRepository::class)] private ParcoursInjectorInterface $parcoursRepository,
        private CandidatureQueryConfig $candidatureQueryConfig,
        PaginatedLookupRepository $paginated
    ) {
        parent::__construct($paginated);
    }

    /**
     * Recherche une candidature à partir de son jeton d'accès unique.
     *
     * @throws Exception
     */
    public function findByTokenAccess(string $tokenAccess): Entity
    {
        return $this->findByKey('token', $tokenAccess);
    }

    /**
     *
     * @param array<string, mixed> $data
     * @return CandidatureDTO
     * @throws Exception
     */
    protected function create(array $data): Entity
    {
        $etat = EtatCandidature::tryFrom($data['etat']) ?? EtatCandidature::ATTENTE;
        $numetudiant = is_null($data['numetudiantcandidat']) ? null : (int) $data['numetudiantcandidat'];

        return new CandidatureDTO(
            $data['nomcandidat'],
            $data['prenomcandidat'],
            $data['emailcandidat'],
            $data['datenaissancecandidat'],
            $numetudiant,
            $data['anneeobtentiondiplome'],
            $data['datedepot'],
            $data['datecloturation'],
            $data['token'],
            $data['diplomecandidat'],
            $data['parcourscandidat'],
            $data['nonce'],
            (bool) $data['est_verifie'],
            $etat,
            $data['id'],
            $this->parcoursRepository
        );
    }

    protected function getEntityName(): string
    {
        return 'candidature';
    }

    protected function getPrimaryKeyName(): string
    {
        return 'id';
    }

    protected function getColumns(): array
    {
        return [
            'nomcandidat',
            'prenomcandidat',
            'emailcandidat',
            'datenaissancecandidat',
            'numetudiantcandidat',
            'anneeobtentiondiplome',
            'datedepot',
            'datecloturation',
            'token',
            'diplomecandidat',
            'parcourscandidat',
            'etat',
            'nonce',
            'est_verifie',
        ];
    }

    protected function getMutableColumns(): array
    {
        return [
            'datecloturation',
            'etat',
            'nonce',
            'est_verifie',
        ];
    }

    /**
     * @param CandidatureDTO $entity
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->id;
    }

    /**
     *
     * @param CandidatureDTO $entity
     * @return array<string, mixed>
     */
    protected function formatData(Entity $entity): array
    {
        return [
            'nomcandidat' => $entity->nomCandidat,
            'prenomcandidat' => $entity->prenomCandidat,
            'emailcandidat' => $entity->email,
            'datenaissancecandidat' => $entity->formatDateNaissance('Y-m-d'),
            'numetudiantcandidat' => $entity->numEtudiant,
            'anneeobtentiondiplome' => $entity->anneeObtention->format('Y'),
            'datedepot' => $entity->formatDateDepot('Y-m-d'),
            'datecloturation' => $entity->formatDateCloturation('Y-m-d'),
            'token' => $entity->tokenAccess,
            'diplomecandidat' => $entity->diplome,
            'parcourscandidat' => $entity->nomparcours,
            'etat' => $entity->getEtat()->value,
            'nonce' => $entity->getNonce(),
            'est_verifie' => $entity->isEstVerifie(),
        ];
    }

    /**
     * Vérifie qu'aucune candidature ouverte (`en attente` ou `doublon`) identique n'existe déjà.
     *
     * @throws DataNotFoundException Si un doublon exact est déjà en cours d'examen.
     */
    public function findIfAlreadyExist(CandidatureDTO $dto): bool
    {
        $sql = "SELECT 1 FROM candidature
                WHERE LOWER(nomcandidat) = LOWER(:nom)
                  AND LOWER(prenomcandidat) = LOWER(:prenom)
                  AND LOWER(emailcandidat) = LOWER(:email)
                  AND datenaissancecandidat = :dateNaissance
                  AND anneeobtentiondiplome = :annee
                  AND diplomecandidat = :diplome
                  AND parcourscandidat = :parcours
                  AND etat IN ('en attente', 'doublon')
                LIMIT 1";

        $statement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $statement->execute([
            ':nom' => trim($dto->nomCandidat),
            ':prenom' => trim($dto->prenomCandidat),
            ':email' => trim($dto->email),
            ':dateNaissance' => $dto->formatDateNaissance('Y-m-d'),
            ':annee' => $dto->anneeObtention->format('Y'),
            ':diplome' => $dto->diplome,
            ':parcours' => $dto->nomparcours,
        ]);

        if ($statement->fetchColumn()) {
            throw new DataNotFoundException("Vous avez déjà une candidature identique en cours d'examen.");
        }

        return false;
    }

    /**
     *
     * @param CandidatureDTO $entity
     * @return array<string, mixed>
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            'datecloturation' => $entity->formatDateCloturation('Y-m-d'),
            'etat' => $entity->getEtat()->value,
            'nonce' => $entity->getNonce(),
            'est_verifie' => $entity->isEstVerifie(),
        ];
    }

    /**
     * Recherche une candidature à partir de son nonce de vérification.
     *
     * @throws Exception
     */
    public function findByNonce(string $nonce): Entity
    {
        return $this->findByKey('nonce', $nonce);
    }

    /**
     * Recherche les candidatures ouvertes similaires (même email, même nom+prénom ou même numéro étudiant),
     * en excluant éventuellement la candidature courante.
     *
     * @return list<CandidatureDTO>
     * @throws Exception
     */
    public function findCandidaturesSimilairesOuvertes(CandidatureDTO $candidature): array
    {
        $conditions = [
            'LOWER(emailcandidat) = LOWER(:email)',
            '(LOWER(nomcandidat) = LOWER(:nom) AND LOWER(prenomcandidat) = LOWER(:prenom))',
        ];
        $params = [
            ':email' => trim($candidature->email),
            ':nom' => trim($candidature->nomCandidat),
            ':prenom' => trim($candidature->prenomCandidat),
        ];

        if ($candidature->numEtudiant !== null && $candidature->numEtudiant !== '') {
            $conditions[] = 'numetudiantcandidat = :numetudiant';
            $params[':numetudiant'] = (int) $candidature->numEtudiant;
        }

        $exclusionSql = '';
        if ($candidature->id !== null) {
            $exclusionSql = ' AND id != :idCourant';
            $params[':idCourant'] = $candidature->id;
        }

        $whereMatch = implode(' OR ', $conditions);
        $sql = "SELECT * FROM candidature
                WHERE etat IN ('en attente', 'doublon')
                  AND ({$whereMatch})
                  {$exclusionSql}
                ORDER BY datedepot DESC, id DESC";

        $stmt = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $stmt->execute($params);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn(array $row) => $this->create($row), $rows);
    }

    /**
     * Bascule vers l'état `doublon` uniquement les candidatures ciblées encore en `ATTENTE`.
     *
     * @param list<int> $ids Identifiants de candidatures à vérifier.
     */
    public function marquerEnDoublon(array $ids): void
    {
        if (empty($ids)) {
            return;
        }

        $placeholders = implode(', ', array_fill(0, count($ids), '?'));
        $sql = "UPDATE candidature SET etat = ? WHERE etat = ? AND id IN ($placeholders)";
        $stmt = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $stmt->execute(array_merge([EtatCandidature::Doublon->value, EtatCandidature::ATTENTE->value], array_values($ids)));
    }

    public function getConfig(): TableQueryConfigInterface&PaginatedConfigInterface
    {
        return $this->candidatureQueryConfig;
    }
}
