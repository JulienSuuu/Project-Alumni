<?php

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;

use WebApp\Attributes\form\NotBlank;

class ModificationDepartement
{
    #[NotBlank(message: "Veuillez sélectionner un département.")]
    public ?string $departement = null;
}