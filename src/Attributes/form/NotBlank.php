<?php

namespace WebApp\Attributes\form;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class NotBlank extends FormConstraint {

    public function __construct(string $message = "Ce champ est obligatoire.")
    {
        parent::__construct($message);
    }


    public function isValid(mixed $value): bool {
        return $value !== null && trim((string)$value) !== '';
    }
}