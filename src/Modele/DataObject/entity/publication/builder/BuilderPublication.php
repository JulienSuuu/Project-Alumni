<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use DateMalformedStringException;
use DateTime;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\EtatPublication;

abstract class BuilderPublication implements BuilderInterface
{
	private ?string $id = null;
	private ?string $titre = null;
	private ?string $contenu = null;
	private ?DateTime $datePublication = null;
	private ?DateTime $dateExpiration = null;
	private ?string $idCreateur = null;
	private ?string $affiche = null;
	private EtatPublication $etatPublication = EtatPublication::OUVERT;

	public function getAffiche(): ?string
	{
		return $this->affiche;
	}

	public function setAffiche(?string $affiche): BuilderPublication
	{
		$this->affiche = $affiche;
		return $this->self();
	}

	public function getEtatPublication(): EtatPublication
	{
		return $this->etatPublication;
	}

	public function setEtatPublication(string|EtatPublication $etatPublication): BuilderPublication
	{
		$this->etatPublication = is_string($etatPublication) ? EtatPublication::tryFrom($etatPublication) : $etatPublication;
		return $this->self();
	}

	public function getId(): ?string
	{
		return $this->id;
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

	public function setId(?string $id): BuilderPublication
	{
		$this->id = $id;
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

	public function setDatePublication(?DateTime $datePublication): BuilderPublication
	{
		$this->datePublication = $datePublication;
		return $this->self();
	}

	public function setIdCreateur(?string $idCreateur): BuilderPublication
	{
		$this->idCreateur = $idCreateur;
		return $this->self();
	}

	/**
	 * @throws DateMalformedStringException
	 */
	public function setDataFromDb(array $data): BuilderPublication
	{
		return $this->self()
			->setId($data["parent_id"])
			->setTitre($data["titre"])
			->setContenu($data["contenu"])
			->setDatePublication(new DateTime($data["datePublication"]))
			->setDateExpiration(new DateTime($data["dureeDeVie"]))
			->setIdCreateur($data["idCreateur"])
			->setAffiche($data["affiche"])
			->setEtatPublication($data["etatPublication"]);
	}

	abstract function self(): BuilderPublication;

	abstract function build(): Publication;

}