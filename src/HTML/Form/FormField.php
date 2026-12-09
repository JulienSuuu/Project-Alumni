<?php

declare(strict_types=1);

namespace WebApp\HTML\Form;

use WebApp\HTML\Form\Constraints\FormConstraint;

class FormField
{
    /** @var list<string> */
    private array $errors = [];

    /**
     * @param list<FormConstraint> $constraints
     * @param array<string|int, string> $options
     */
    public function __construct(
        public readonly string $name,
        public readonly string $label,
        public readonly InputType $type = InputType::Text,
        private array $constraints = [],
        private mixed $value = null,
        public readonly array $options = [],
    ) {}

    public function addConstraint(FormConstraint $constraint): self
    {
        $this->constraints[] = $constraint;

        return $this;
    }

    /**
     * @return list<FormConstraint>
     */
    public function getConstraints(): array
    {
        return $this->constraints;
    }

    public function setValue(mixed $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }

    public function validate(): bool
    {
        $this->errors = [];

        foreach ($this->constraints as $constraint) {
            if (!$constraint->isValid($this->value)) {
                $this->errors[] = $constraint->getMessage();
            }
        }

        return $this->errors === [];
    }

    /**
     * @return list<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Fusionne les attributs HTML de toutes les contraintes du champ.
     *
     * @return array<string, string|int|bool>
     */
    public function getHtmlAttributes(): array
    {
        $attributes = [];

        foreach ($this->constraints as $constraint) {
            foreach ($constraint->getHtmlAttributes() as $attr => $val) {
                $attributes[$attr] = $val;
            }
        }

        return $attributes;
    }
}