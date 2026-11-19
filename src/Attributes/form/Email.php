<?php

namespace WebApp\Attributes\form;

use Attribute;

/**
 * Attribut de vérification de formulaire sur les mails
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class Email extends FormConstraint
{
    public function __construct(
        string $message = "Le format de l'adresse email est invalide."
    ) {
        parent::__construct($message);
    }

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }
}