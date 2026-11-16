<?php

namespace WebApp\Attributes\form;

use Attribute;

/**
 * Attribut de vérification de formulaire sur les noms
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class PersonName extends Regex {
    public function __construct(
        string $message = "Le champ ne doit contenir que des lettres, espaces, apostrophes et tirets."
    ) {
        parent::__construct('/^\p{L}+(?:[ \'-]\p{L}+)*$/u', $message );
    }

    /**
     * Vérifie que la valeur saisite respecte le pattern regex (majuscule, miniscule, pas de nombre, pas de double tirets..)
     * @param mixed $value
     * @return bool
     */
    public function isValid(mixed $value): bool {
        if ($value === null || $value === '') {
            return true;
        }
        return (bool) preg_match('/^\p{L}+(?:[ \'-]\p{L}+)*$/u', (string)$value);
    }
}