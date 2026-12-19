<?php

namespace WebApp\Modele\Repository;

use PDO;
use WebApp\Attributes\component\Repository as RepositoryAttribute;
use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\base\Repository;
use WebApp\Modele\Repository\base\Savor\AlumniParcoursSavorInterface;
use WebApp\Modele\Repository\cache\ParcoursCachedRepository;

/**
 * Repository portant sur l'association Alumni et Parcours (0,*-*)
 * <p>Peut être injecté via l'interface {@link AlumniParcoursInjectorInterface}</p>
 */
#[RepositoryAttribute]
class AlumniParcoursRepository extends Repository implements AlumniParcoursInjectorInterface, AlumniParcoursSavorInterface
{
    public function __construct( #[Inject(ParcoursCachedRepository::class)] private ParcoursInjectorInterface  $parcoursRepository)
    {
    }

    /**
     * <p>Sauvegarde ou met à jour le nouveau parcours associé à l'alumni</p>
     * @param AlumniParcours $entity les données
     * @return bool
     */
    public function saveOrUpdate(AlumniParcours $entity): bool
    {
        $sql = "INSERT INTO {$this->getEntityName()} (idalumni, nomparcours, anneeobtention) 
                VALUES (:idalumni, :nomparcours, :anneeobtention)
                ON CONFLICT (idalumni, nomparcours) 
                DO UPDATE SET anneeobtention = EXCLUDED.anneeobtention";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        return $statement->execute($this->formatData($entity));
    }

    /**
     * <p>Cherche tous les parcours associé à l'alumni</p>
     * @param string $idAlumni
     * @return array
     */
    public function findForAlumni(string $idAlumni): array
    {
        return $this->findByField("idalumni", $idAlumni);
    }

    /**
     * <p>Cherche tous les départements associé à un alumni</p>
     * @param string $idAlumni
     * @return array
     */
    #[\Deprecated]
    public function findDepartementsByAlumni(string $idAlumni): array
    {
        $sql = "SELECT DISTINCT p.nomdepartement 
                FROM {$this->getEntityName()} ap
                JOIN parcours p ON ap.nomparcours = p.nomparcours
                WHERE ap.idalumni = :idAlumni";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(['idAlumni' => $idAlumni]);

        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    protected function create(array $data): Entity
    {
        return new AlumniParcours(
            $data["idalumni"],
            $data["nomparcours"],
            $data["anneeobtention"] ?? null,
            $this->parcoursRepository
        );
    }

    protected function getEntityName(): string
    {
        return "alumni_parcours";
    }

    protected function getPrimaryKeyName(): string
    {
        return "idalumni";
    }

    protected function getColumns(): array
    {
        return ["idalumni", "nomparcours", "anneeobtention"];
    }

    protected function getMutableColumns(): array
    {
        return ["anneeobtention"];
    }

    /**
     * @param AlumniParcours $entity
     * @return int|string
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->idAlumni;
    }


    /**
     * @param AlumniParcours $entity
     * @return array
     */
    protected function formatData(Entity $entity): array
    {
        return [
            "idalumni" => $entity->idAlumni,
            "nomparcours" => $entity->nomParcours,
            "anneeobtention" => $entity->anneeObtention
        ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        return [
            "anneeobtention" => $entity->anneeObtention
        ];
    }
}