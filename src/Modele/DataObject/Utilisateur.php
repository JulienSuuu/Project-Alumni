<?php

namespace WebApp\Modele\DataObject;

class Utilisateur
{
	private string $nom;
	private string $prenom;
	private string $dateNaissance; // Pas sûr de rester un string
	private string $mail;
	private array $departement;
	private array $diplome;
	private array $parcours;
	private int $anneeObtention;
	private string $numeroEtudiant = "";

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

	public function getDepartement(): array
	{
		return $this->departement;
	}

	public function setDepartement(array $departement): void
	{
		$this->departement = $departement;
	}

	public function getDiplome(): array
	{
		return $this->diplome;
	}

	public function setDiplome(array $diplome): void
	{
		$this->diplome = $diplome;
	}

	public function getAnneeObtention(): int
	{
		return $this->anneeObtention;
	}

	public function setAnneeObtention(int $anneeObtention): void
	{
		$this->anneeObtention = $anneeObtention;
	}

	public function getParcours(): array
	{
		return $this->parcours;
	}

	public function setParcours(array $parcours): void
	{
		$this->parcours = $parcours;
	}

	public function getNumeroEtudiant(): string
	{
		return $this->numeroEtudiant;
	}

	public function setNumeroEtudiant(string $numeroEtudiant): void
	{
		$this->numeroEtudiant = $numeroEtudiant;
	}

	/**
	 * @param string $nom
	 * @param string $prenom
	 * @param string $dateNaissance
	 * @param string $mail
	 * @param array $departement
	 * @param array $diplome
	 * @param array $parcours
	 * @param int $anneeObtention
	 * @param string $numeroEtudiant
	 */
	public function __construct(string $nom, string $prenom, string $dateNaissance, string $mail, array $departement, array $diplome, array $parcours, int $anneeObtention, string $numeroEtudiant)
	{
		$this->nom = $nom;
		$this->prenom = $prenom;
		$this->dateNaissance = $dateNaissance;
		$this->mail = $mail;
		$this->departement = $departement;
		$this->diplome = $diplome;
		$this->parcours = $parcours;
		$this->anneeObtention = $anneeObtention;
		$this->numeroEtudiant = $numeroEtudiant;
	}
}