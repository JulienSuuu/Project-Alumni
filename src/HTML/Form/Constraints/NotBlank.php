<?php

namespace WebApp\HTML\Form\Constraints;

use WebApp\HTML\Form\ConstraintType;

class NotBlank implements FormConstraint
{

    public function __construct(
        private string $message = "Ce champs est obligatoire",
    )
    {}


    public function isValid(mixed $value): bool
    {
        return $value !== null && trim((string)$value) !== '';
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getHtmlAttributes(): array
    {
        return [
            ConstraintType::REQUIRE->value => true,
        ];
    }
}