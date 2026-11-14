<?php

namespace WebApp\Attributes\form;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class PersonName extends Regex {
    public function __construct(
        string $message = "Le champ ne doit contenir que des lettres, espaces, apostrophes et tirets."
    ) {
        parent::__construct('/^\p{L}+(?:[ \'-]\p{L}+)*$/u', $message );
    }

    public function isValid(mixed $value): bool {
        if ($value === null || $value === '') {
            return true;
        }
        return (bool) preg_match('/^\p{L}+(?:[ \'-]\p{L}+)*$/u', (string)$value);
    }
}