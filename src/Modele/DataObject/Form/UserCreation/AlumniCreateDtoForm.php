<?php

namespace WebApp\Modele\DataObject\Form\UserCreation;

use WebApp\Attributes\form\DateRange;
use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\OnlyNumber;
use WebApp\Attributes\form\YearRange;
use WebApp\Modele\DataObject\Form\CandidatureFormDto;

class AlumniCreateDtoForm extends UserCreateDtoForm
{
    #[OnlyNumber(exactLength: 8, message: "Le numéro étudiant doit contenir exactement 8 chiffres")]
    public ?string $numEtudiant = null;

    #[NotBlank]
    #[DateRange('-100 years', 'today', "La date de naissance doit être comprise entre il y a 100 ans et aujourd'hui.")]
    public ?string $dateNaissance = null;

    #[NotBlank]
    public ?string $parcours = null;

    #[NotBlank]
    #[YearRange(min: 1968, max: 'current', message: "L'année d'obtention doit être comprise entre 1968 et l'année actuelle.")]
    public ?string $anneeObtention = null;
}