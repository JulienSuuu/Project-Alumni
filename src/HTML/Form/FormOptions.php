<?php

namespace WebApp\HTML\Form;

/**
 * Conteneur des options de choix
 */
final class FormOptions
{
    /** @var array<string, array<string|int, string>> */
    private array $options = [];

    /**
     * @param array<string, array<string|int, string>> $options
     */
    public function __construct(array $options = [])
    {
        foreach ($options as $fieldName => $choices) {
            $this->set($fieldName, $choices);
        }
    }

    /**
     * @param array<string|int, string> $choices
     */
    public function set(string $fieldName, array $choices): self
    {
        $normalized = [];
        foreach ($choices as $value => $label) {
            if (is_scalar($label)) {
                $normalized[$value] = (string) $label;
            }
        }

        $this->options[$fieldName] = $normalized;

        return $this;
    }

    /**
     * @return array<string|int, string>
     */
    public function get(string $fieldName): array
    {
        return $this->options[$fieldName] ?? [];
    }

    public function has(string $fieldName): bool
    {
        return isset($this->options[$fieldName]) && $this->options[$fieldName] !== [];
    }

    /**
     * @return array<string, array<string|int, string>>
     */
    public function all(): array
    {
        return $this->options;
    }
}