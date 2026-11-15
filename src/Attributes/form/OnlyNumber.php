<?php

namespace WebApp\Attributes\form;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class OnlyNumber extends FormConstraint
{
    public function __construct(
        public ?int $exactLength = null,
        string $message = "Ce champ doit contenir uniquement des chiffres."
    ) {
        parent::__construct($message);
    }

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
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
}