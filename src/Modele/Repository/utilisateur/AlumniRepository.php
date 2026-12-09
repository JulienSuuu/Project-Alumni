<?php

namespace WebApp\Modele\Repository\utilisateur;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AArchiverRepository;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use PDO;
/**
 * Repository portant sur l'association Utilisateur et Alumni (héritage)
 * @template-extends UtilisateurRepository<Alumni>
 */
#[Repository]
class AlumniRepository extends UtilisateurRepository
{
    /**
     * @param AlumniParcoursRepository $alumniParcoursRepository le repository à injecter à l'alumni pour le lazy loading
     * @param AArchiverRepository $aArchiverRepository le aArchiver à injecter à l'alumni pour le lazy loading
     */
    public function __construct(private AlumniParcoursRepository $alumniParcoursRepository,private AArchiverRepository $aArchiverRepository)
    {}

    public function toArchive(string $idUtilisateur):bool{
        $toArchive = $this->aArchiverRepository->hasBeenAskedToArchive($idUtilisateur);
        return $toArchive;
    }

    /**
     * <p>Récupère les données ou null pour vérifier si un alumni existe déjà</p>
     * @param string $nom
     * @param string $prenom
     * @param string $dateNaissance
     * @return ?array<string, string>
     */
    public function findByNomPrenomDateNaissance(string $nom, string $prenom, string $dateNaissance): ?array
    {
        $sql = "SELECT p.id, p.email, p.etatu FROM utilisateur p JOIN alumni c ON {$this->getJoinCondition()} WHERE LOWER(p.nom) = LOWER(:nom) AND LOWER(p.prenom) = LOWER(:prenom) AND c.datenaissance = :datenaissance";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':datenaissance' => $dateNaissance
        ]);

        $row = $statement->fetch();
        if ($row === false) {
            return null;
        }

        /**
         * @var array<string, string> $row
         */
        return $row;
    }


    protected function getChildEntityName(): string
    {
        return "alumni";
    }

    protected function getChildPrimaryKeyName(): string
    {
        return "idalumni";
    }

    protected function getChildColumns(): array
    {
        return ["idalumni", "numetudiant", "lienlinkedin", "statutactuel", "dispomentorat", "dispotemoignage", "dispojury", "disporecrutement", "datenaissance", "nomusage", "emailsecondaire"];
    }

    protected function getChildMutableColumns(): array
    {
        return ["numetudiant", "lienlinkedin", "statutactuel", "dispomentorat", "dispotemoignage", "dispojury", "disporecrutement", "datenaissance", "nomusage", "emailsecondaire"];
    }

    protected function getJoinCondition(): string
    {
        return "p.id = c.idalumni";
    }

    /**
     * @param Alumni $entity
     * @return array
     */
    protected function formatChildData(Entity $entity): array
    {
        return [
            "idalumni" => $entity->id,
            "numetudiant" => $entity->getNumetudiant(),
            "lienlinkedin" => $entity->getLienlinkedin(),
            "statutactuel" => $entity->getStatutActuel(),
            "dispomentorat"=> $entity->isDispomentorat(),
            "dispotemoignage"=> $entity->isDispoTemoignage(),
            "dispojury"=> $entity->isDispojury(),
            "disporecrutement"=> $entity->isDisporecrutement(),
            "datenaissance"=> $entity->getDatenaissance()->format('Y-m-d'),
            "nomusage"=> $entity->getNomusage(),
            "emailsecondaire"=> $entity->getEmailSecondaire()
        ];
    }

    /**
     * @param Alumni $entity
     * @return array
     */
    protected function formatMutableChildData(Entity $entity): array
    {
        return [
            "numetudiant" => $entity->getNumetudiant(),
            "lienlinkedin" => $entity->getLienlinkedin(),
            "statutactuel" => $entity->getStatutActuel(),
            "dispomentorat"=> $entity->isDispomentorat(),
            "dispotemoignage"=> $entity->isDispoTemoignage(),
            "dispojury"=> $entity->isDispojury(),
            "disporecrutement"=> $entity->isDisporecrutement(),
            "datenaissance"=> $entity->getDatenaissance()->format('Y-m-d'),
            "nomusage"=> $entity->getNomusage(),
            "emailsecondaire"=> $entity->getEmailSecondaire()
        ];
    }

    protected function create(array $data): Entity
    {
        return new BuilderAlumni()
            ->setDataFromDb($data)
            ->setNumEtudiant( $data["numetudiant"] ?? null)
            ->setLienlinkedin($data["lienlinkedin"])
            ->setStatutActuel($data["statutactuel"])
            ->setDispomentorat($data["dispomentorat"] ?? false)
            ->setDispoJury($data["dispojury"] ?? false)
            ->setDisporecrutement($data["disporecrutement"] ?? false)
            ->setDispoTemoignage($data["dispotemoignage"] ?? false)
            ->setDatenaissance($data["datenaissance"] )
            ->setNomusage($data["nomusage"])
            ->setEmailSecondaire($data["emailsecondaire"])
            ->setAlumniParcoursInjector($this->alumniParcoursRepository)
            ->setToArchiveInjector($this->aArchiverRepository)
            ->build();
    }

    public function supports(Role $role): bool
    {
        return $role === Role::Alumni;
    }

    public function emailExiste(string $email): bool
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $sql = "SELECT 1 FROM utilisateur WHERE LOWER(email) = LOWER(:email) LIMIT 1";
        $statement = $pdo->prepare($sql);
        $statement->execute([':email' => trim($email)]);

        return (bool)$statement->fetchColumn();
    }
    /**
     * Recherche un compte Alumni existant correspondant à une candidature
     * (par même email, même nom+prénom ou même numéro étudiant).
     * @return ?array<string, mixed>
     */
    public function findDoublonExistant(
        string $nom,
        string $prenom,
        ?string $email = null,
        ?int $numEtudiant = null
    ): ?array {
        $conditions = [
            "(LOWER(p.nom) = LOWER(:nom) AND LOWER(p.prenom) = LOWER(:prenom))"
        ];
        $params = [
            ':nom' => trim($nom),
            ':prenom' => trim($prenom),
        ];

        if ($email !== null && trim($email) !== '') {
            $conditions[] = "LOWER(p.email) = LOWER(:email)";
            $params[':email'] = trim($email);
        }

        if ($numEtudiant !== null) {
            $conditions[] = "c.numetudiant = :numetudiant";
            $params[':numetudiant'] = $numEtudiant;
        }

        $where = implode(' OR ', $conditions);
        $sql = "SELECT p.id, p.nom, p.prenom, p.email, p.etatu,
                       c.datenaissance, c.numetudiant, c.emailsecondaire
                FROM utilisateur p
                JOIN alumni c ON {$this->getJoinCondition()}
                WHERE {$where}
                LIMIT 1";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute($params);

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    /**
     * Récupère les diplômes/parcours déjà rattachés à un Alumni (pour l'affichage comparatif)
     * @return array<int, array<string, mixed>>
     */
    public function findParcoursDetailsByAlumni(string $idAlumni): array
    {
        $sql = "SELECT ap.nomparcours, ap.anneeobtention, pa.diplomeparcours, pa.nomdepartement
                FROM alumni_parcours ap
                JOIN parcours pa ON ap.nomparcours = pa.nomparcours
                WHERE ap.idalumni = :idAlumni
                ORDER BY ap.anneeobtention DESC";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':idAlumni' => $idAlumni]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function completerProfilDepuisFusion(string $idAlumni, ?string $emailSecondaire, ?int $numEtudiant): void
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $sql = "UPDATE alumni 
            SET emailsecondaire = COALESCE(NULLIF(emailsecondaire, ''), :emailSecondaire),
                numetudiant = COALESCE(numetudiant, :numEtudiant)
            WHERE idalumni = :idAlumni";

        $statement = $pdo->prepare($sql);
        $statement->bindValue(':emailSecondaire', $emailSecondaire, $emailSecondaire === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $statement->bindValue(':numEtudiant', $numEtudiant, $numEtudiant === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $statement->bindValue(':idAlumni', $idAlumni);
        $statement->execute();
    }
}