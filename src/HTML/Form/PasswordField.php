<?php

declare(strict_types=1);

namespace WebApp\HTML\Form;

use WebApp\HTML\Form\Constraints\FormConstraint;

final class PasswordField extends FormField
{
    /**
     * @param list<FormConstraint> $constraints
     * @param array<string|int, string> $options
     */
    public function __construct(
        string $name,
        string $label,
        array $constraints = [],
        mixed $value = null,
        array $options = [],
    ) {
        parent::__construct($name, $label, InputType::Password, $constraints, $value, $options);
    }
}