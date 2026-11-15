<?php

namespace WebApp\Attributes\form;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class LengthMin extends FormConstraint
{
    public function __construct(private int $min, string $message = "Texte trop court.")
    {
        parent::__construct($message);
    }

    public function isValid(mixed $value): bool
    {
        return mb_strlen((string)$value) >= $this->min;
    }
}