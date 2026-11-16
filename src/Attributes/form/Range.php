<?php

namespace WebApp\Attributes\form;

use Attribute;

/**
 * Attribut de vérification de formulaire sur un intervalle d'entier
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class Range extends FormConstraint {
    public function __construct(public int $min, public int $max, string $message = "Valeur hors limites.") {
        parent::__construct($message);
    }

    /**
     * Vérifie que la valeur soit bien entre les deux bornes attribuées
     * @param mixed $value
     * @return bool
     */
    public function isValid(mixed $value): bool {
        if ($value === null || $value === '') return true;
        $val = filter_var($value, FILTER_VALIDATE_INT);
        return $val !== false && $val >= $this->min && $val <= $this->max;
    }
}