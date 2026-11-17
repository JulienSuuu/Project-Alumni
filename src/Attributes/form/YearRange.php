<?php

namespace WebApp\Attributes\form;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class YearRange extends FormConstraint
{
    public function __construct(
        public int $min,
        public int|string $max = 'current',
        string $message = "L'année est hors limites."
    ) {
        parent::__construct($message);
    }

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