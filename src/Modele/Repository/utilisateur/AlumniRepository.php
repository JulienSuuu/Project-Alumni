<?php

namespace WebApp\Modele\Repository\utilisateur;

use Exception;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
/**
 * Repository portant sur l'association Utilisateur et Alumni (héritage)
 * @template-extends UtilisateurRepository<Alumni>
 */
#[Repository]
class AlumniRepository extends UtilisateurRepository
{
    /**
     * @param AlumniParcoursRepository $alumniParcoursRepository le repository à injecter à l'alumni pour le lazy loading
     */
    public function __construct(AlumniParcoursRepository $alumniParcoursRepository)
    {}

    /**
     * <p>Récupère les données ou null pour vérifier si un alumni existe déjà</p>
     * @param string $nom
     * @param string $prenom
     * @param string $dateNaissance
     * @return ?array<string, string>
     */
    public function findByNomPrenomDateNaissance(string $nom, string $prenom, string $dateNaissance): ?array
    {
        $sql = "SELECT p.email, p.etatu FROM utilisateur p JOIN alumni c ON {$this->getJoinCondition()} WHERE p.nom = :nom AND p.prenom = :prenom AND c.datenaissance = :datenaissance";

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

    /**
     * @throws Exception
     */
    public function findByNonce(string $nonce) : Entity{
        return $this->findByKey("nonce", $nonce);
    }


    protected function getChildEntityName(): string
    {
        return "alumni";
    }

    protected function getChildColumns(): array
    {
        return ["idalumni", "numetudiant", "lienlinkedin", "statutactuel", "dispomentorat", "dispotemoignage", "dispojury", "disporecrutement", "datenaissance", "nomusage", "emailsecondaire", "nonce", "est_verifie"];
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
            "dispotemoignage"=> $entity->isDispotemoignage(),
            "dispojury" => $entity->isDispojury(),
            "disporecrutement" => $entity->isDisporecrutement(),
            "datenaissance"=> $entity->getDatenaissance()->format("Y-m-d"),
            "nomusage"=> $entity->getNomusage(),
            "emailsecondaire"=> $entity->getEmailSecondaire(),
            "nonce"=>$entity->getNonce(),
            "est_verifie"=>$entity->isEstVerifie(),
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
            "dispotemoignage"=> $entity->isDispomentorat(),
            "dispojury"=> $entity->isDispojury(),
            "disporecrutement"=> $entity->isDisporecrutement(),
            "datenaissance"=> $entity->getDatenaissance(),
            "nomusage"=> $entity->getNomusage(),
            "emailsecondaire"=> $entity->getEmailSecondaire(),
            "nonce"=>$entity->getNonce(),
            "est_verifie"=>$entity->isEstVerifie(),
        ];
    }

    protected function create(array $data): Entity
    {
        return (new BuilderAlumni())
            ->setData($data)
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
            ->build();
    }

    public function supports(Role $role): bool
    {
        return $role === Role::Alumni;
    }

}