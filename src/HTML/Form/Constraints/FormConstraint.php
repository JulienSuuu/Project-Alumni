<?php

namespace WebApp\HTML\Form\Constraints;

interface FormConstraint
{
    public function isValid(mixed $value): bool;

    public function getMessage(): string;

    /**
     * @return array<string, string|int|bool>
     */
    public function getHtmlAttributes(): array;
}