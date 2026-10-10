<?php

namespace WebApp\Modele\DataObject;

class Utilisateur
{
	private int $id;
	private string $nom;
	private string $prenom;
	private string $dateNaissance; // Pas sûr de rester un string
	private string $mail;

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


	/**
	 * @param int $id
	 * @param string $nom
	 * @param string $prenom
	 * @param string $dateNaissance
	 * @param string $mail
	 */
	public function __construct(int $id, string $nom, string $prenom, string $dateNaissance, string $mail)
	{
		$this->id = $id;
		$this->nom = $nom;
		$this->prenom = $prenom;
		$this->dateNaissance = $dateNaissance;
		$this->mail = $mail;
	}
}