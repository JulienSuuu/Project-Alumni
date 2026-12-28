<?php

namespace WebApp\Modele\Repository\publication;

use DateMalformedStringException;
use Exception;
use PDO;
use Random\RandomException;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\builder\SqlQueryInterface;
use WebApp\Modele\Repository\config\EvenementQueryConfig;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;

/**
 * @extends PublicationRepository<Evenement>
 */
#[Repository]
class EvenementRepository extends PublicationRepository
{
    public function __construct(
        private EvenementQueryConfig $evenementQueryConfig,
        PaginatedLookupRepository $paginated
    ) {
        parent::__construct($paginated);
    }

    protected function getChildColumns(): array
    {
        return [
            'idevenement',
            'typeevenement',
            'heuredebut',
            'heurefin',
            'idauteur',
        ];
    }

    protected function getChildEntityName(): string
    {
        return 'evenements';
    }

    protected function getChildPrimaryKeyName(): string
    {
        return 'idevenement';
    }

    protected function getChildMutableColumns(): array
    {
        return ['typeevenement'];
    }

    protected function getJoinCondition(): string
    {
        return 'p.idpublication = c.idevenement';
    }

    /**
     * @param Evenement $entity
     * @return array<string, mixed>
     */
    protected function formatChildData(Entity $entity): array
    {
        return [
            'idevenement' => $entity->id,
            'typeevenement' => $entity->getTypeEvenement()?->value,
            'heuredebut' => $entity->getHeureDebut()->format('H:i:s'),
            'heurefin' => $entity->getHeureFin()->format('H:i:s'),
            'idauteur' => $entity->getIdCreateur(),
        ];
    }

    /**
     * @param Evenement $entity
     * @return array<string, string|null>
     */
    protected function formatMutableChildData(Entity $entity): array
    {
        return [
            'typeevenement' => $entity->getTypeEvenement()->value,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @throws DateMalformedStringException|RandomException
     */
    protected function create(array $data): Entity
    {
        // TODO: ajouter injecteur utilisateur (le service UtilisateurService ayant une méthode findById())
        return new BuilderEvenement()
            ->setDataFromDb($data)
            ->build();
    }

    /**
     * Retourne les lignes brutes d'événements ciblant les départements fournis,
     * dédoublonnées par `idevenement`.
     *
     * @param Departement[] $departements Indexé par nom de département (clés utilisées via `array_keys()`).
     * @return list<array<string, mixed>>
     * @throws Exception
     */
    public function getEvenementsByDepartement(array $departements): array
    {
        $result = [];
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare(
            'SELECT p.idpublication AS id,
				p.titrepublication AS titre,
       			p.descriptionpublication AS description,
       			p.datepublication AS "datePublication",
       			p.dateexpiration AS "dureeDeVie",
       			p.datedebut AS "dateDebut",
       			p.datefin AS "dateFin",
				p.affiche,
       			p.etatpublication AS etat,
       			e.idauteur AS "idCreateur",
       			e.heuredebut, e.heurefin, e.typeevenement,
       			e.idevenement
         		FROM cibler_departement_evenement c
         		JOIN evenements e ON e.idevenement = c.idevenement
         		JOIN publications p ON p.idpublication = e.idevenement
         		WHERE c.nomdepartement = :nomdepartement'
        );

        foreach (array_keys($departements) as $departement) {
            $statement->execute(['nomdepartement' => $departement]);
            foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $result[$row['idevenement']] = $row;
            }
        }

        return array_values($result);
    }

    /**
     * Associe un événement à une liste de départements.
     *
     * @param list<string> $departements Noms de départements à cibler.
     * @throws Exception
     */
    public function assignDepartement(array $departements, Publication $event): void
    {
        foreach ($departements as $departement) {
            $sql = 'INSERT INTO cibler_departement_evenement VALUES (:idevenement, :nomdepartement)';
            $pdo = ConnexionBaseDeDonnees::getPdo();
            $statement = $pdo->prepare($sql);
            $statement->execute([
                'idevenement' => $event->getId(),
                'nomdepartement' => $departement,
            ]);
        }
    }

    protected function customizeQueryBuilder(SqlQueryInterface $builder): SqlQueryInterface
    {
        return parent::customizeQueryBuilder($builder);
    }

    public function getConfig(): TableQueryConfigInterface&PaginatedConfigInterface
    {
        return $this->evenementQueryConfig;
    }
}
