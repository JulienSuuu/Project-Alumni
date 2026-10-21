<?php

namespace WebApp\Modele\DataObject\builder;
use DateTime;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\DroitRGPD;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Role;
use WebApp\Modele\DataObject\Utilisateur;

/**
 * @template U of Utilisateur
 * @template B of BuilderUtilisateur
 */
abstract class BuilderUtilisateur
{
    private ?string $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $motdepasse;

    private ?string $telephone;
    private ?string $photoprofil;
    private ?DroitRGPD $droitRGPD;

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
        return $this->motdepasse;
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

    public function getDroitRGPD(): ?DroitRGPD
    {
        return $this->droitRGPD;
    }

    private Role $role = Role::GUEST;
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
     * @param Role|string $role
     * @return B
     */
    public function setRole(Role|string $role): BuilderUtilisateur
    {$this->role = Role::tryFrom($role) ?? $role;return $this->self();}


    /**
     * @param string|EtatUtilisateur $etatUtilisateur
     * @return B
     */
    public function setEtatUtilisateur(string|EtatUtilisateur $etatUtilisateur): BuilderUtilisateur
    {$this->etatUtilisateur = EtatUtilisateur::tryFrom($etatUtilisateur) ?? $etatUtilisateur;return $this->self();}

    public function setDroitRGPD(?DroitRGPD $droitRGPD): BuilderUtilisateur
    {
        $this->droitRGPD = $droitRGPD;
        return $this->self();
    }

    /**
     * @param array $data
     * @return B
     */
    public function setData(array $data) : BuilderUtilisateur{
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
            ->setDroitRGPD($data["droitRGPD"]);
    }



    /**
     * @return U
     */
    abstract function build(): Utilisateur;

    /**
     * @return B
     */
    abstract function self() : BuilderUtilisateur;
}