<?php

namespace WebApp\Modele\DataObject\Form;


use WebApp\Attributes\form\Regex;

class ModificationUtilisateurForm extends PersonForm
{
    #[Regex("/^(?:(?:\+|00)33|0)\s*[1-9](?:[\s.-]*\d{2}){4}$/", "Le numéro de téléphone est invalide. Veuillez entrer un numéro de téléphone français.")]
    public ?string $numTel = null;
    public ?string $photoProfil = null;
}