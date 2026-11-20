<?php

namespace WebApp\Modele\DataObject\Form;

use WebApp\Attributes\form\DateRange;
use WebApp\Attributes\form\Email;
use WebApp\Attributes\form\Length;
use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\OnlyNumber;
use WebApp\Attributes\form\YearRange;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Modele\DataObject\Form\base\FormInterface;

class CandidatureFormDto extends PersonForm implements FormInterface
{
    #[NotBlank(message: "L'adresse email est obligatoire.")]
    #[Length(254, "L'adresse email est trop longue.")]
    #[Email(message: "Le format de l'adresse email est invalide.")]
    public ?string $email = null;

    #[NotBlank(message: "La date de naissance est obligatoire.")]
    #[DateRange('-100 years', 'today', "La date de naissance doit être comprise entre il y a 100 ans et aujourd'hui.")]
    public ?string $dateNaissance = null;

    #[NotBlank(message: "Veuillez sélectionner un département.")]
    public ?string $departement = null;

    #[OnlyNumber(exactLength: 8, message: "Le numéro étudiant doit contenir exactement 8 chiffres.")]
    public ?string $numEtudiant = null;

    #[NotBlank(message: "Veuillez sélectionner un diplôme.")]
    public ?string $diplome = null;

    #[NotBlank(message: "Veuillez sélectionner un parcours.")]
    public ?string $parcours = null;

    #[NotBlank(message: "L'année d'obtention est obligatoire.")]
    #[OnlyNumber(message: "L'année d'obtention doit être un nombre valide.")]
    #[YearRange(min: 1968, max: 'current', message: "L'année d'obtention doit être comprise entre 1968 et l'année actuelle.")]
    public ?string $anneeObtention = null;
}