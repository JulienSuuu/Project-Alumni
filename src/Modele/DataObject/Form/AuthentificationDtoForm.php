<?php

namespace WebApp\Modele\DataObject\Form;

use WebApp\Attributes\form\Email;
use WebApp\Attributes\form\Length;
use WebApp\Attributes\form\LengthMin;
use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\Regex;
use WebApp\Modele\DataObject\Form\base\FormInterface;

class AuthentificationDtoForm implements FormInterface
{
    #[NotBlank]
    #[Length(254, "Votre login doit contenir au maximum 254 caractères")]
    #[Email]
    public ?string $login;

    #[NotBlank]
    public ?string $password;
}