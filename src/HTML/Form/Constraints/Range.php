<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use WebApp\HTML\Form\ConstraintType;

final class Range implements FormConstraint
{
    public function __construct(
        private readonly int $min,
        private readonly int $max,
        private readonly string $message = 'Valeur hors limites.',
    ) {}

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_scalar($value) || is_bool($value)) {
            return false;
        }

        $val = filter_var($value, FILTER_VALIDATE_INT);

        return $val !== false && $val >= $this->min && $val <= $this->max;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return array<string, string|int|bool>
     */
    public function getHtmlAttributes(): array
    {
        return [
            ConstraintType::MIN->value => $this->min,
            ConstraintType::MAX->value => $this->max,
        ];
    }
}