<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\builder;
use WebApp\Lib\UuidGenerator;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

/**
 * @template U of Utilisateur
 * @template B of BuilderUtilisateur
 */
abstract class BuilderUtilisateur implements BuilderInterface
{
    private ?string $id = null;
    private ?string $nom = null;
    private ?string $prenom = null;
    private ?string $email = null;
    private ?string $motdepasse = null;

    private ?string $telephone = null;
    private ?string $photoprofil = null;
    private ?string $nonce  = null;
    private bool $est_verifie = false;
    private bool $toArchive = false;
    private ?AArchiverInjectorInterface $toArchiveInjector = null;

    public function getId(): string
    {
        return $this?->id ?? UuidGenerator::guidv4();
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getMotdepasse(): string
    {
        return $this->motdepasse ?? '';
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }



    public function getPhotoprofil(): ?string
    {
        return $this->photoprofil;
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function getEtatUtilisateur(): EtatUtilisateur
    {
        return $this->etatUtilisateur;
    }

    public function getNonce(): ?string
    {
        return $this->nonce;
    }

    public function isEstVerifie(): bool
    {
        return $this->est_verifie;
    }

    public function getToArchive(): bool
    {
        return $this->toArchive;
    }



    private Role $role;
    private EtatUtilisateur $etatUtilisateur = EtatUtilisateur::ATTENTE;

    /**
     * @param string $id
     * @return B
     */
    public function setId(string $id): BuilderUtilisateur
    {
        $this->id = $id;
        return $this->self();
    }

    /**
     * @param string $nom
     * @return B
     */
    public function setNom(string $nom): BuilderUtilisateur
    {$this->nom = $nom;return $this->self();}

    /**
     * @param string $prenom
     * @return B
     */
    public function setPrenom(string $prenom): BuilderUtilisateur
    {$this->prenom = $prenom;return $this->self();}

    /**
     * @param string $email
     * @return B
     */
    public function setEmail(string $email): BuilderUtilisateur
    {$this->email = $email;return $this->self();}

    /**
     * @param string $motdepasse
     * @return B
     */
    public function setMotdepasse(string $motdepasse): BuilderUtilisateur
    {$this->motdepasse = $motdepasse;return $this->self();}

    /**
     * @param string|null $telephone
     * @return B
     */
    public function setTelephone(?string $telephone): BuilderUtilisateur
    {$this->telephone = $telephone;return $this->self();}


    /**
     * @param string|null $photoprofil
     * @return B
     */
    public function setPhotoprofil(?string $photoprofil): BuilderUtilisateur
    {$this->photoprofil = $photoprofil;return $this->self();}


    /**
     * @param string|null $nonce
     * @return B
     */
    public function setNonce(?string $nonce): BuilderUtilisateur
    {
        $this->nonce = $nonce;return $this->self();
    }

    /**
     * @param bool $est_verifie
     * @return B
     */
    public function setEstVerifie(bool $est_verifie): BuilderUtilisateur
    {
        $this->est_verifie = $est_verifie;return $this->self();
    }

    /**
     * @param bool $toArchive
     * @return B
     */
    public function setToArchive(bool $toArchive): BuilderUtilisateur
    {
        $this->toArchive = $toArchive;return $this->self();
    }


    /**
     * @param Role|string $role
     * @return B
     */
    public function setRole(Role|string $role): BuilderUtilisateur
    {
        $this->role = is_string($role) ? Role::tryFrom($role) : $role;

        return $this->self();}


    /**
     * @param string|EtatUtilisateur $etatUtilisateur
     * @return B
     */
    public function setEtatUtilisateur(string|EtatUtilisateur $etatUtilisateur): BuilderUtilisateur
    {$this->etatUtilisateur = is_string($etatUtilisateur) ? EtatUtilisateur::tryFrom($etatUtilisateur) : $etatUtilisateur;return $this->self();}


    /**
     * @param array $data
     * @return B
     */
    public function setDataFromDb(array $data) : BuilderUtilisateur{
        return $this->self()
            ->setId($data["parent_id"])
            ->setNom($data["nom"])
            ->setPrenom($data["prenom"])
            ->setEmail($data["email"])
            ->setMotdepasse($data["motdepasse"])
            ->setRole($data["roleutilisateur"])
            ->setEtatUtilisateur($data["etatu"])
            ->setTelephone($data["numtelephone"])
            ->setPhotoprofil($data["photoprofil"])
            ->setNonce($data["nonce"])
            ->setEstVerifie((bool) $data["est_verifie"]);
    }



    /**
     * @return Utilisateur
     */
    abstract function build(): Utilisateur;

    /**
     * @return B
     */
    abstract function self() : BuilderUtilisateur;

    public function setToArchiveInjector(AArchiverInjectorInterface $injector): BuilderUtilisateur {
        $this->toArchiveInjector = $injector;
        return $this->self();
    }

    public function getToArchiveInjector(): ?AArchiverInjectorInterface {
        return $this->toArchiveInjector;
    }
}