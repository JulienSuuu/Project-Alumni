<?php

namespace WebApp\Attributes\form;

use Attribute;
use DateTime;

/**
 * Attribut de vérification de formulaire sur une période de date
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class DateRange extends FormConstraint
{
    /**
     * @param string $min le minimum (-100 years, -1 day...)
     * @param string $max le maximum (today...)
     * @param string $message
     */
    public function __construct(
        public string $min = '',
        public string $max = '',
        string $message = "La date n'est pas dans une période valide."
    ) {
        parent::__construct($message);
    }

    /**
     * Vérifie si la période choisit est entre les deux bornes
     * @param mixed $value
     * @return bool
     * @throws \DateMalformedStringException
     */
    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        $dateObj = DateTime::createFromFormat('Y-m-d', (string)$value);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $value) {
            return false;
        }

        if ($this->min !== '') {
            $minDate = new DateTime($this->min);
            if ($dateObj < $minDate) {
                return false;
            }
        }

        if ($this->max !== '') {
            $maxDate = new DateTime($this->max);
            if ($dateObj > $maxDate) {
                return false;
            }
        }

        return true;
    }
}