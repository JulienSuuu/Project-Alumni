<?php

namespace WebApp\Modele\DataObject\entity\publication;

use AllowDynamicProperties;
use DateTime;
use Random\RandomException;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\publication\base\PublicationInterface;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderPublication;
use WebApp\Modele\DataObject\enum\EtatPublication;

#[AllowDynamicProperties]
abstract class Publication implements Entity, PublicationInterface
{
    readonly public string $id;
    private string $titre;
    private string $contenu;
    private DateTime $datePublication;
    private ?DateTime $dateDebut;
    private ?DateTime $dateFin;
    private DateTime $dateExpiration;
    private ?string $idCreateur;
    private EtatPublication $etatPublication;
    private ?string $affiche;

    public function hasEtat(EtatPublication $etatPublication): bool
    {
        return $this->etatPublication === $etatPublication;
    }

    public function hasId(string $id): bool
    {
        return $this->id === $id;
    }

	/**
	 * @throws RandomException
	 */
	public function __construct(BuilderPublication $builder)
    {
        $this->id = $builder->getId();
        $this->titre = $builder->getTitre();
        $this->contenu = $builder->getContenu();
        $this->datePublication = $builder->getDatePublication();
        $this->dateDebut = $builder->getDateDebut();
        $this->dateFin = $builder->getDateFin();
        $this->dateExpiration = $builder->getDateExpiration();
        $this->idCreateur = $builder->getIdCreateur();
        $this->etatPublication = $builder->getEtat();
        $this->affiche = $builder->getAffiche();
    }

    public function getAffiche(): ?string
    {
        return $this->affiche;
    }

    public function setAffiche(?string $affiche): void
    {
        $this->affiche = $affiche;
    }

    public function getImage(): ?string
    {
        return $this->affiche;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function getDatePublication(): DateTime
    {
        return $this->datePublication;
    }

    public function getDateDebut(): ?DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?DateTime $dateDebut): void
    {
        $this->dateDebut = $dateDebut;
    }

    public function getDateFin(): ?DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(?DateTime $dateFin): void
    {
        $this->dateFin = $dateFin;
    }

    public function getDureeDeVie(): DateTime
    {
        return $this->dateExpiration;
    }

    public function getIdCreateur(): ?string
    {
        return $this->idCreateur;
    }

    public function getEtat(): EtatPublication
    {
        return $this->etatPublication;
    }

    public function getDateExpiration(): DateTime
    {
        return $this->dateExpiration;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function setContenu(string $contenu): void
    {
        $this->contenu = $contenu;
    }

    public function setDatePublication(DateTime $datePublication): void
    {
        $this->datePublication = $datePublication;
    }

    public function setDureeDeVie(DateTime $dureeDeVie): void
    {
        $this->dateExpiration = $dureeDeVie;
    }

    public function setIdCreateur(?string $idCreateur): void
    {
        $this->idCreateur = $idCreateur;
    }

    public function setEtatPublication(EtatPublication $etatPublication): void
    {
        $this->etatPublication = $etatPublication;
    }

    public function setDateExpiration(DateTime $dateExpiration): void
    {
        $this->dateExpiration = $dateExpiration;
    }
}