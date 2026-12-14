<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use AllowDynamicProperties;
use DateMalformedStringException;
use DateTime;
use WebApp\Lib\UuidGenerator;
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

	public function setEtat(string|EtatPublication $etat): BuilderPublication
	{
		$this->etatPublication = is_string($etat)
			? (EtatPublication::tryFrom($etat) ?? EtatPublication::OUVERT)
			: $etat;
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
        $id = $data["parent_id"] ?? $data["idpublication"] ?? null;
        $titre = $data["titrepublication"] ?? $data["titre"] ?? '';
        $desc = $data["descriptionpublication"] ?? $data["contenu"] ?? '';
        $datePub = !empty($data["datepublication"]) ? new DateTime($data["datepublication"]) : new DateTime('today');
        $dateExp = !empty($data["dateexpiration"]) ? new DateTime($data["dateexpiration"]) : new DateTime('+60 days');
        $dateDeb = !empty($data["datedebut"]) ? new DateTime($data["datedebut"]) : null;
        $dateFin = !empty($data["datefin"]) ? new DateTime($data["datefin"]) : null;

        return $this->self()
            ->setId($id)
            ->setTitre($titre)
            ->setContenu($desc)
            ->setDatePublication($datePub)
            ->setDateDebut($dateDeb)
            ->setDateFin($dateFin)
            ->setDateExpiration($dateExp)
            ->setIdCreateur($data["idauteur"] ?? $data["idCreateur"] ?? null)
            ->setAffiche($data["affiche"] ?? null)
            ->setEtatPublication($data["etatpublication"] ?? EtatPublication::OUVERT);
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

    abstract function self(): BuilderPublication;

	abstract function build(): Publication;
}