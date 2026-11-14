<?php

namespace WebApp\Attributes\form;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class Length extends FormConstraint {
    public function __construct(public int $max, public string $message = "Texte trop long.") {
        parent::__construct();
    }
    public function isValid(mixed $value): bool {
        return mb_strlen((string)$value) <= $this->max;
    }
}