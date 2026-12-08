<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use WebApp\HTML\Form\ConstraintType;

final class YearRange implements FormConstraint
{
    public function __construct(
        private readonly int $min,
        private readonly int|string $max = 'current',
        private readonly string $message = "L'année est hors limites.",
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
        if ($val === false) {
            return false;
        }

        $maxYear = $this->resolveMaxYear();

        return $val >= $this->min && $val <= $maxYear;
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
            ConstraintType::MAX->value => $this->resolveMaxYear(),
        ];
    }

    private function resolveMaxYear(): int
    {
        return $this->max === 'current'
            ? (int) date('Y')
            : (int) $this->max;
    }
}