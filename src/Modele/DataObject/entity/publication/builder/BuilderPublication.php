<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use DateTime;
use WebApp\Modele\DataObject\base\BuilderInterface;

abstract class BuilderPublication implements BuilderInterface
{
	private ?string $id = null;
	private ?string $titre = null;
	private ?string $contenu = null;
	private ?DateTime $datePublication = null;
	private ?DateTime $dureeDeVie = null;
	private ?string $idCreateur = null;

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
		return $this->dateValidite;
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
		$this->dateValidite = $dateValidite;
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

	abstract function self() : BuilderPublication;

	abstract function build() : Publication;

}