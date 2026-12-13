<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use AllowDynamicProperties;
use DateMalformedStringException;
use DateTime;
use Random\RandomException;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\EtatPublication;

#[AllowDynamicProperties]
abstract class BuilderPublication implements BuilderInterface
{
	private ?string $id = null;
	private ?string $titre = null;
	private ?string $contenu = null;
	private ?DateTime $datePublication = null;
	private ?DateTime $dateExpiration = null;
	private ?string $idCreateur = null;
	private ?string $affiche = null;
	private ?DateTime $dateDebut = null;
	private ?DateTime $dateFin = null;
	private ?EtatPublication $etat = EtatPublication::ACTIF;

	public function getEtat(): ?EtatPublication
	{
		return $this->etat;
	}

	public function setEtat(?EtatPublication $etat): BuilderPublication
	{
		$this->etat = $etat;
		return $this->self();
	}

	public function getAffiche(): ?string
	{
		return $this->affiche;
	}

	public function setAffiche(?string $affiche): BuilderPublication
	{
		$this->affiche = $affiche;
		return $this->self();
	}

	/**
	 * @throws RandomException
	 */
	public function getId(): ?string
	{
		return $this->id ?? UuidGenerator::guidv4();
	}

	public function getTitre(): ?string
	{
		return $this->titre;
	}

	public function getContenu(): ?string
	{
		return $this->contenu;
	}

	public function getDatePublication(): ?DateTime
	{
		return $this->datePublication;
	}

	public function getDateExpiration(): ?DateTime
	{
		return $this->dateExpiration;
	}

	public function getIdCreateur(): ?string
	{
		return $this->idCreateur;
	}

	public function setDatePublication(?DateTime $datePublication): BuilderPublication
	{
		$this->datePublication = $datePublication;
		return $this->self();
	}

	public function setTitre(?string $titre): BuilderPublication
	{
		$this->titre = $titre;
		return $this->self();
	}

	public function setContenu(?string $contenu): BuilderPublication
	{
		$this->contenu = $contenu;
		return $this->self();
	}

	public function setDateExpiration(?DateTime $dateValidite): BuilderPublication
	{
		$this->dateExpiration = $dateValidite;
		return $this->self();
	}

	public function setIdCreateur(?string $idCreateur): BuilderPublication
	{
		$this->idCreateur = $idCreateur;
		return $this->self();
	}

	public function getDateDebut(): ?DateTime
	{
		return $this->dateDebut;
	}

	public function setDateDebut(?DateTime $dateDebut): BuilderPublication
	{
		$this->dateDebut = $dateDebut;
		return $this->self();
	}

	public function getDateFin(): ?DateTime
	{
		return $this->dateFin;
	}

	public function setDateFin(?DateTime $dateFin): BuilderPublication
	{
		$this->dateFin = $dateFin;
		return $this->self();
	}

	/**
	 * @throws DateMalformedStringException
	 */
	public function setDataFromDb(array $data): BuilderPublication
	{
		return $this->self()
			->setTitre($data["titre"])
			->setContenu($data["contenu"])
			->setDateExpiration(new DateTime($data["dureeDeVie"]))
			->setIdCreateur($data["idCreateur"])
			->setAffiche($data["affiche"])
			->setDateDebut(new DateTime($data["dateDebut"]))
			->setDateFin(new DateTime($data["dateFin"]))
			->setDatePublication(new DateTime($data["datePublication"]));
	}

	abstract function self(): BuilderPublication;

	abstract function build(): Publication;
}