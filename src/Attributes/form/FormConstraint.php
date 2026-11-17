<?php

namespace WebApp\Attributes\form;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
abstract class FormConstraint {
    public function __construct(
        public string $message = "Valeur invalide."
    ) {}

    abstract public function isValid(mixed $value): bool;

}