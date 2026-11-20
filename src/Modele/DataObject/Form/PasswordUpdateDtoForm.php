<?php

namespace WebApp\Modele\DataObject\Form;

use WebApp\Attributes\form\LengthMin;
use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\Regex;
use WebApp\Modele\DataObject\Form\base\FormInterface;

class PasswordUpdateDtoForm implements FormInterface
{
    #[NotBlank]
    #[LengthMin(12, "Votre mot de passe doit contenir au minimum 12 caractères")]
    #[Regex('/[A-Z]/', "Votre mot de passe doit contenir au minimum une majuscule")]
    #[Regex(pattern: '/[a-z]/', message: 'Le mot de passe doit contenir au moins une minuscule.')]
    #[Regex(pattern: '/[0-9]/', message: 'Le mot de passe doit contenir au moins un chiffre.')]
    #[Regex(pattern: '/[^a-zA-Z0-9]/', message: 'Le mot de passe doit contenir au moins un caractère spécial.')]
    public ?string $nouveauMotDePasse;

    #[NotBlank]
    #[LengthMin(12, "Votre mot de passe doit contenir au minimum 12 caractères")]
    #[Regex('/[A-Z]/', "Votre mot de passe doit contenir au minimum une majuscule")]
    #[Regex(pattern: '/[a-z]/', message: 'Le mot de passe doit contenir au moins une minuscule.')]
    #[Regex(pattern: '/[0-9]/', message: 'Le mot de passe doit contenir au moins un chiffre.')]
    #[Regex(pattern: '/[^a-zA-Z0-9]/', message: 'Le mot de passe doit contenir au moins un caractère spécial.')]
    public ?string $confirmation;
}