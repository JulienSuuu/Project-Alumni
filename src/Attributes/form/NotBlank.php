<?php

namespace WebApp\Attributes\form;

use Attribute;

/**
 * Attribut de vérification de formulaire d'un champ vide
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class NotBlank extends FormConstraint {

    public function __construct(string $message = "Ce champ est obligatoire.")
    {
        parent::__construct($message);
    }

    /**
     * Vérifie si la valeur saisite n'est pas vide ou null
     * @param mixed $value
     * @return bool
     */
    public function isValid(mixed $value): bool {
        return $value !== null && trim((string)$value) !== '';
    }
}