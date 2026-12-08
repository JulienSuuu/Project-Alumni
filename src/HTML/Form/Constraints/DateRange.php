<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use DateMalformedStringException;
use DateTimeImmutable;

final class DateRange implements FormConstraint
{
    public function __construct(
        private readonly string $min = '',
        private readonly string $max = '',
        private readonly string $message = "La date n'est pas dans une période valide.",
    ) {}

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_string($value)) {
            return false;
        }

        $dateObj = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($dateObj === false || $dateObj->format('Y-m-d') !== $value) {
            return false;
        }

        try {
            if ($this->min !== '') {
                $minDate = new DateTimeImmutable($this->min)->setTime(0, 0);
                if ($dateObj < $minDate) {
                    return false;
                }
            }

            if ($this->max !== '') {
                $maxDate = new DateTimeImmutable($this->max)->setTime(23, 59, 59);
                if ($dateObj > $maxDate) {
                    return false;
                }
            }
        } catch (DateMalformedStringException) {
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
        $attributes = [];

        try {
            if ($this->min !== '') {
                $attributes['min'] = new DateTimeImmutable($this->min)->format('Y-m-d');
            }

            if ($this->max !== '') {
                $attributes['max'] = new DateTimeImmutable($this->max)->format('Y-m-d');
            }
        } catch (DateMalformedStringException) {
            return [];
        }

        return $attributes;
    }
}