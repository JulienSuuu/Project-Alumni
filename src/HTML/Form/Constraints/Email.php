<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

final readonly class Email implements FormConstraint
{
    public function __construct(
        private string $message = "Le format de l'adresse email est invalide.",
    ) {}

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_string($value)) {
            return false;
        }

        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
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
        return [];
    }
}