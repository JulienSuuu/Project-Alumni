<?php

namespace WebApp\Attributes\form;

use Attribute;

/**
 * Attribut de vérification de formulaire sur les périodes d'années
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class YearRange extends FormConstraint
{
    /**
     * @param int $min
     * @param int|string $max current spécifié l'année actuelle
     * @param string $message
     */
    public function __construct(
        public int $min,
        public int|string $max = 'current',
        string $message = "L'année est hors limites."
    ) {
        parent::__construct($message);
    }

    /**
     * Vérifie que la valeur saisit soit entre les deux bornes d'années attribuées
     * @param mixed $value
     * @return bool
     */
    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        $val = filter_var($value, FILTER_VALIDATE_INT);
        if ($val === false) {
            return false;
        }

        $maxYear = $this->max === 'current' ? (int) date('Y') : (int) $this->max;

        return $val >= $this->min && $val <= $maxYear;
    }
}