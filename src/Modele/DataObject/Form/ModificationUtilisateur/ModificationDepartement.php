<?php

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;

use WebApp\Attributes\form\NotBlank;

class ModificationDepartement extends PersonForm
{
    #[NotBlank(message: "Veuillez sélectionner un département.")]
    public ?string $departement = null;
}