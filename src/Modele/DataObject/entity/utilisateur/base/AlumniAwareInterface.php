<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\base;

use DateTime;
use WebApp\Modele\DataObject\entity\AlumniParcours;

interface AlumniAwareInterface
{
    public function getNumEtudiant(): ?int;

    public function getStatutActuel(): ?string;

    public function getDateNaissance(): DateTime;

    public function getEmailSecondaire(): ?string;

    public function getLienLinkedin(): ?string;

    public function isDispoMentorat(): ?bool;

    public function isDispoTemoignage(): ?bool;

    public function isDispoJury(): ?bool;

    public function isDispoRecrutement(): ?bool;

    /**
     * @return AlumniParcours[]
     */
    public function getAlumniParcours(): array;
}