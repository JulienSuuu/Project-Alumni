<?php

namespace WebApp\Modele\DataObject;

class Utilisateur
{
	private int $id;
	private string $nom;
	private string $prenom;
	private string $dateNaissance; // Pas sûr de rester un string
	private string $mail;
    private EtatUtilisateur $etat;

    /**
     * @var Role[]
     */
    private array $roles;

    function hasRole(Role $role): bool
    {
        return in_array($role, $this->roles);
    }

    function hasEtat(EtatUtilisateur $etat): bool
    {return $this->etat === $etat;}

	private ?string $motDePasse;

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

	public function getDateNaissance(): string
	{
		return $this->dateNaissance;
	}

	public function setDateNaissance(string $dateNaissance): void
	{
		$this->dateNaissance = $dateNaissance;
	}

	public function getMail(): string
	{
		return $this->mail;
	}

	public function setMail(string $mail): void
	{
		$this->mail = $mail;
	}

	public function getId(): int
	{
		return $this->id;
	}

	public function setId(int $id): void
	{
		$this->id = $id;
	}

	public function getMotDePasse(): string
	{
		return $this->motDePasse;
	}

	public function setMotDePasse(string $motDePasse): void
	{
		$this->motDePasse = $motDePasse;
	}

    public function getEtat(): EtatUtilisateur {
        return $this->etat;
    }


	/**
	 * @param int $id
	 * @param string $nom
	 * @param string $prenom
	 * @param string $dateNaissance
	 * @param string $mail
     * @param Role[] $roles
	 */
	public function __construct(int $id, string $nom, string $prenom, string $dateNaissance, string $mail, string $motDePasse, array $roles, string $etat)
	{
		$this->id = $id;
		$this->nom = $nom;
		$this->prenom = $prenom;
		$this->dateNaissance = $dateNaissance;
		$this->mail = $mail;
        $this->roles = Role::fromArray($roles);
        $this->etat = EtatUtilisateur::tryFrom($etat);
		$this->motDePasse = $motDePasse;
	}


    public static function creeParBaseDeDonnees(array $donnees): self
    {
        $rolesBruts = $donnees["roleutilisateur"] ?? $donnees["roles"] ?? [];
        if (is_string($rolesBruts)) {
            $roles = [$rolesBruts];
        } elseif (is_array($rolesBruts)) {
            $roles = $rolesBruts;
        } else {
            $roles = [];
        }

        return new Utilisateur(
            (int)$donnees["id"],
            $donnees["nom"],
            $donnees["prenom"],
            $donnees["datenaissance"] ?? $donnees["dateNaissance"],
            $donnees["email"] ?? $donnees["mail"],
            $donnees["motdepasse"] ?? $donnees["motDePasse"],
            $roles,
            $donnees["etatu"] ?? $donnees["etat"]
        );
    }

    public function verifierMotDePasse(string $motDePasseEnClair): bool
    {
        if ($this->motDePasse === null) {
            return false;
        }
        return password_verify($motDePasseEnClair, $this->motDePasse);
    }

    public function updateSession(){
        if(session_status() === PHP_SESSION_NONE){
            return;
        }

        session_regenerate_id(true);

        $_SESSION["utilisateur"] = [
            "id" => $this->id,
            "mail" => $this->mail,
            "roles" => $this->roles,
            "etat" => $this->etat,
        ];
    }
}