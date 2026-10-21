<?php

namespace WebApp\Modele\DataObject;

use DateTime;

abstract class Utilisateur implements Entity
{
    readonly public string $id;

	private string $nom;
	private string $prenom;
	private DateTime $dateNaissance;

    private string $motDePasse;

    private string $email;

    private EtatUtilisateur $etat;

    private Role $role;

    private ?string $nomUsage;

    private ?string $numeroTelephone;

    private ?string $emailSecondaire;

    private ?string $photoprofil;


    function hasRole(Role $role): bool
    {return $this->role === $role;}

    function hasEtat(EtatUtilisateur $etat): bool
    {return $this->etat === $etat;}


    /**
     * @param int $id
     * @param string $nom
     * @param string $prenom
     * @param string $dateNaissance
     * @param string $mail
     * @param string $motDePasse
     * @param string $role
     * @param string $etat
     * @param string|null $nomUsage
     * @param string|null $numeroTelephone
     * @param string|null $emailSecondaire
     * @param string|null $photoprofil
     */
	public function __construct(
        string $id,
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $mail,
        string $motDePasse,
        string $role,
        string $etat,
        ?string $nomUsage,
        ?string $numeroTelephone,
        ?string $emailSecondaire,
        ?string $photoprofil
    )
	{
		$this->id = $id;
		$this->nom = $nom;
		$this->prenom = $prenom;
		$this->dateNaissance = DateTime::createFromFormat('Y-m-d', $dateNaissance);
		$this->email = $mail;
        $this->role = Role::tryFrom($role);
        $this->etat = EtatUtilisateur::tryFrom($etat);
		$this->motDePasse = $motDePasse;

        $this->nomUsage = $nomUsage;
        $this->numeroTelephone = $numeroTelephone;
        $this->emailSecondaire = $emailSecondaire;
        $this->photoprofil = $photoprofil;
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

    public function getDateNaissance(): DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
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

    public function getNomUsage(): ?string
    {
        return $this->nomUsage;
    }

    public function setNomUsage(?string $nomUsage): void
    {
        $this->nomUsage = $nomUsage;
    }

    public function getNumeroTelephone(): ?string
    {
        return $this->numeroTelephone;
    }

    public function setNumeroTelephone(?string $numeroTelephone): void
    {
        $this->numeroTelephone = $numeroTelephone;
    }

    public function getEmailSecondaire(): ?string
    {
        return $this->emailSecondaire;
    }

    public function setEmailSecondaire(?string $emailSecondaire): void
    {
        $this->emailSecondaire = $emailSecondaire;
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
}