<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use DateTimeImmutable;
use DateTimeInterface;

final readonly class DateRange implements FormConstraint
{
    private ?DateTimeImmutable $minDate;
    private ?DateTimeImmutable $maxDate;

    public function __construct(
        ?DateTimeInterface $min = null,
        ?DateTimeInterface $max = null,
        private string     $message = "La date n'est pas dans une période valide.",
        private string     $format = 'Y-m-d',
    ) {
        $this->minDate = $min !== null
            ? DateTimeImmutable::createFromInterface($min)->setTime(0, 0)
            : null;
        $this->maxDate = $max !== null
            ? DateTimeImmutable::createFromInterface($max)->setTime(23, 59, 59)
            : null;
    }

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_string($value)) {
            return false;
        }

        $dateObj = DateTimeImmutable::createFromFormat('!' . $this->format, $value);
        if ($dateObj === false || $dateObj->format($this->format) !== $value) {
            return false;
        }

        if ($this->minDate !== null && $dateObj < $this->minDate) {
            return false;
        }

        if ($this->maxDate !== null && $dateObj > $this->maxDate) {
            return false;
        }

        return true;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return array<string, string>
     */
    public function getHtmlAttributes(): array
    {
        $attributes = [];

        if ($this->minDate !== null) {
            $attributes['min'] = $this->minDate->format($this->format);
        }

        if ($this->maxDate !== null) {
            $attributes['max'] = $this->maxDate->format($this->format);
        }

        return $attributes;
    }
}