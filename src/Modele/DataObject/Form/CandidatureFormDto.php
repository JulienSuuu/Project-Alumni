<?php

namespace WebApp\Modele\DataObject\Form;

namespace WebApp\Modele\DataObject\Form;


use WebApp\Attributes\form\DateRange;
use WebApp\Attributes\form\Email;
use WebApp\Attributes\form\Length;
use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\OnlyNumber;
use WebApp\Attributes\form\PersonName;
use WebApp\Attributes\form\YearRange;
use WebApp\Modele\DataObject\Form\base\FormInterface;

class CandidatureFormDto implements FormInterface
{
    #[NotBlank(message: "Le nom est obligatoire.")]
    #[Length(50, "Le nom dépasse la limite autorisé de 50 caractères")]
    #[PersonName(message: "Le nom ne doit contenir que des lettres et des tirets simples.")]
    public ?string $nom = null;

    #[NotBlank(message: "Le prénom est obligatoire.")]
    #[Length(50, "le prénom dépasse la limite autorisé de 50 caractères")]
    #[PersonName(message: "Le prénom ne doit contenir que des lettres et des tirets simples.")]
    public ?string $prenom = null;

    #[NotBlank(message: "L'adresse email est obligatoire.")]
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