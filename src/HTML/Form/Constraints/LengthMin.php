<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use WebApp\HTML\Form\ConstraintType;

final readonly class LengthMin implements FormConstraint
{
    public function __construct(
        private int    $min,
        private string $message = 'Texte trop court.',
    ) {}

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_scalar($value)) {
            return false;
        }

        return mb_strlen((string) $value) >= $this->min;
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
            ConstraintType::MIN_LENGTH->value => $this->min,
        ];
    }
}