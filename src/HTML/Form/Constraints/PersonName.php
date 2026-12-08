<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use WebApp\HTML\Form\ConstraintType;

final class PersonName implements FormConstraint
{
    private const string PHP_PATTERN = '/^\p{L}+(?:[ \'-]\p{L}+)*$/u';
    private const string HTML_PATTERN = '[\p{L}]+(?:[ \'\-][\p{L}]+)*';

    public function __construct(
        private readonly string $message = 'Le champ ne doit contenir que des lettres, espaces, apostrophes et tirets.',
    ) {}

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_scalar($value)) {
            return false;
        }

        return preg_match(self::PHP_PATTERN, (string) $value) === 1;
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
            ConstraintType::PATTERN->value => self::HTML_PATTERN,
        ];
    }
}