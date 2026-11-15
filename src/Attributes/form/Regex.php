<?php

namespace WebApp\Attributes\form;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY|Attribute::IS_REPEATABLE)]
class Regex extends FormConstraint {
    public function __construct(public string $pattern, string $message = "Format invalide.") {
        parent::__construct($message);
    }

    public function isValid(mixed $value): bool {
        if ($value === null || $value === '') return true;
        return (bool) preg_match($this->pattern, (string)$value);
    }
}