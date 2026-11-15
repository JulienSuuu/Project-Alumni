<?php

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;

use WebApp\Attributes\form\Email;
use WebApp\Attributes\form\Length;
use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\PersonName;
use WebApp\Attributes\form\Regex;

abstract class PersonForm{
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
    public ?string $photoProfil = null;
    #[Regex("/^(?:(?:\+|00)33|0)\s*[1-9](?:[\s.-]*\d{2}){4}$/", "Le numéro de téléphone est invalide. Veuillez entrer un numéro de téléphone français.")]
    public ?string $numTel = null;
}