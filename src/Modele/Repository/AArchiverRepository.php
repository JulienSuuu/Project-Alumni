<?php

namespace WebApp\Modele\Repository;

use PDO;
use WebApp\Attributes\component\Repository as RepositoryAttribute;
use WebApp\Modele\DataObject\entity\AArchiver;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;
use WebApp\Modele\Repository\base\Repository;
use Exception;

/**
 * Repository portant sur l'association Alumni et Parcours (0,*-*)
 * <p>Peut être injecté via l'interface {@link AlumniParcoursInjectorInterface}</p>
 */
#[RepositoryAttribute]
class AArchiverRepository extends Repository implements AArchiverInjectorInterface
{
    public function __construct(private ParcoursRepository $parcoursRepository)
    {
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
     * <p>Cherche si un alumni à envoyé une demande d'archivage</p>
     * @param string $idUtilisateur,
     * @return bool
     * @throws Exception
     */
    public function hasBeenAskedToArchive(string $idUtilisateur): bool
    {
        try {
            $res = $this->findByKey("id", $idUtilisateur);
            return $res->getAArchiver() ?? false;
        } catch (\Exception $exception) {
            return false;
        }
    }

    protected function create(array $data): Entity
    {
        return new AArchiver(
            $data["id"],
            $data["a_archiver"] ?? false
        );
    }

    protected function getEntityName(): string
    {
        return "a_archiver";
    }

    protected function getPrimaryKeyName(): string
    {
        return "id";
    }

    protected function getColumns(): array
    {
        return ["id", "a_archiver"];
    }

    protected function getMutableColumns(): array
    {
        return ["a_archiver"];
    }

    /**
     * @param AArchiver $entity
     * @return int|string
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->id;
    }


    /**
     * @param AArchiver $entity
     * @return array
     */
    protected function formatData(Entity $entity): array
    {
        return [
            "id" => $entity->id,
            "a_archiver" => $entity->demande_archivage,
        ];
    }

    /**
     * @param AArchiver $entity
     * @return array
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            "a_archiver" => $entity->demande_archivage
        ];
    }
}