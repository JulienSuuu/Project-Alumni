<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\extension;

use DateTime;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\TypeEvenement;

class EvenementData
{
    public function __construct(private array $data)
    {}


    public function getData(): array{
        return $this->data;
    }
    public function getFromData(string $key): mixed{
        return $this->data[$key] ?? null;
    }

    public function getType() : ?TypeEvenement
    {
        return $this->getFromData("typeevenement") !== null ? TypeEvenement::tryFrom($this->getFromData("typeevenement")) : null;
    }

    public function getTitre() : string {
        return $this->getFromData("titre") ?? '';
    }

    public function getContenu() : string {
        return $this->getFromData("contenu") ?? '';
    }

    public function getDatePublication() : DateTime {
        return $this->getFromData("datePublication") ;
    }

    public function getDateExpiration() : DateTime {
        return $this->getFromData("dateExpiration");
    }

    public function getHeureDebut() : DateTime {
        return $this->getFromData("heureDebut");
    }

    public function getHeureFin() : DateTime {
        return $this->getFromData("heureFin");
    }

    public function getId() : string {
        return $this->getFromData("id") ?? '';
    }

    public function getIdCreateur() : string {
        return $this->getFromData("idCreateur") ?? '';
    }

    public function getEtatPublication() : EtatPublication {
        return $this->getFromData("etatPublication") ?? EtatPublication::OUVERT;
    }

    public function getAffiche() : string
    {
        return $this->getFromData("affiche") ?? false;
    }

}