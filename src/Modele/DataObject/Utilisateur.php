<?php

namespace WebApp\Modele\DataObject;

use DateTime;
use WebApp\Modele\DataObject\builder\BuilderUtilisateur;

abstract class Utilisateur implements Entity
{
    readonly public string $id;

	private string $nom;
	private string $prenom;

    private string $motDePasse;

    private string $email;

    private EtatUtilisateur $etat;

    private Role $role;

    private ?string $numeroTelephone;

    private ?string $photoprofil;

    private ?DroitRGPD $droitRGPD;


    function hasRole(Role $role): bool
    {return $this->role === $role;}

    function hasEtat(EtatUtilisateur $etat): bool
    {return $this->etat === $etat;}


    /**
     * @param BuilderUtilisateur $builder
     */
	public function __construct(
        BuilderUtilisateur $builder
    )
	{
		$this->id = $builder->getId();
		$this->nom = $builder->getNom();
		$this->prenom = $builder->getPrenom();
		$this->email = $builder->getEmail();
        $this->role = $builder->getRole();
        $this->etat = $builder->getEtatUtilisateur();
		$this->motDePasse = $builder->getMotDePasse();

        $this->numeroTelephone = $builder->getTelephone();
        $this->photoprofil = $builder->getPhotoprofil();
	}

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): void
    {
        $this->motDePasse = $motDePasse;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
        $this->updateSession();
    }

    public function getEtat(): EtatUtilisateur
    {
        return $this->etat;
    }

    public function setEtat(EtatUtilisateur $etat): void
    {
        $this->etat = $etat;
        $this->updateSession();
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function setRole(Role $role): void
    {
        $this->role = $role;
        $this->updateSession();
    }


    public function getNumeroTelephone(): ?string
    {
        return $this->numeroTelephone;
    }

    public function setNumeroTelephone(?string $numeroTelephone): void
    {
        $this->numeroTelephone = $numeroTelephone;
    }

    public function getPhotoprofil(): ?string
    {
        return $this->photoprofil ?? $this->getInitiales();
    }

    public function setPhotoprofil(?string $photoprofil): void
    {
        $this->photoprofil = $photoprofil;
    }

    public function getInitiales(): string
    {
        $nom = $this->getNom();
        $prenom = $this->getPrenom();

        return strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
    }

    public function updateSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION["utilisateur"] = [
            "id" => $this->id,
            "mail" => $this->email,
            "role" => $this->role,
            "etat" => $this->etat,
        ];
    }

    abstract function getDetails() : array;

    public function getDroitRGPD(): ?DroitRGPD
    {
        return $this->droitRGPD;
    }

    public function setDroitRGPD(?DroitRGPD $droitRGPD): void
    {
        $this->droitRGPD = $droitRGPD;
    }
}