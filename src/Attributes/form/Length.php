<?php

namespace WebApp\Attributes\form;

use Attribute;

/**
 * Attribut de vérification de formulaire sur la taille max d'un champ de saisi
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class Length extends FormConstraint {
    public function __construct(public int $max, public string $message = "Texte trop long.") {
        parent::__construct();
    }

    /**
     * Vérifie si la valeur saisite est inférieur ou égal à celle attribué
     * @param mixed $value
     * @return bool
     */
    public function isValid(mixed $value): bool {
        return mb_strlen((string)$value) <= $this->max;
    }
}