<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use WebApp\HTML\Form\ConstraintType;

final readonly class OnlyNumber implements FormConstraint
{
    public function __construct(
        private ?int   $exactLength = null,
        private string $message = 'Ce champ doit contenir uniquement des chiffres.',
    ) {}

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_scalar($value)) {
            return false;
        }

        $stringVal = (string) $value;

        if (!ctype_digit($stringVal)) {
            return false;
        }

        if ($this->exactLength !== null && mb_strlen($stringVal) !== $this->exactLength) {
            return false;
        }

        return true;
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
        if ($this->exactLength !== null) {
            return [
                ConstraintType::PATTERN->value => '\d{' . $this->exactLength . '}',
                ConstraintType::MIN_LENGTH->value => $this->exactLength,
                ConstraintType::MAX_LENGTH->value => $this->exactLength,
            ];
        }

        return [
            ConstraintType::PATTERN->value => '\d+',
        ];
    }
}