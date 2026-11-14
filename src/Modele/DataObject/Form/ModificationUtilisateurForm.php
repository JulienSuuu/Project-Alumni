<?php

namespace WebApp\Modele\DataObject\Form;

use WebApp\Attributes\form\Email;
use WebApp\Attributes\form\NotBlank;

class ModificationUtilisateurForm
{
    #[NotBlank(message: "L'adresse email est obligatoire.")]
    #[Email]
    public ?string $mail = null;
}