<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use DateTime;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;

abstract class BuilderPublication implements BuilderInterface
{
	private ?string $id = null;
	private ?string $titre = null;
	private ?string $contenu = null;
	private ?DateTime $datePublication = null;
	private ?DateTime $dureeDeVie = null;
	private ?string $idCreateur = null;
	private ?string $image = null;
	private EtatPublication $etatPublication = EtatPublication::OUVERT;

	public function getImage(): ?string
	{
		return $this->image;
	}

	public function setImage(?string $image): BuilderPublication
	{
		$this->image = $image;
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

	public function getDureeDeVie(): ?DateTime
	{
		return $this->dureeDeVie;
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

	public function setDureeDeVie(?DateTime $dateValidite): BuilderPublication
	{
		$this->dureeDeVie = $dateValidite;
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

	abstract function self(): BuilderPublication;

	abstract function build(): Publication;

}