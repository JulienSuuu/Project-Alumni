<?php

namespace WebApp\Attributes\form;

use Attribute;
use DateTime;

#[Attribute(Attribute::TARGET_PROPERTY)]
class DateRange extends FormConstraint
{
    public function __construct(
        public string $min = '',
        public string $max = '',
        string $message = "La date n'est pas dans une période valide."
    ) {
        parent::__construct($message);
    }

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