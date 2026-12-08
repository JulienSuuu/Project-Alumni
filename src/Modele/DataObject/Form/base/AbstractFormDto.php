<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form\base;



use WebApp\HTML\Form\FormField;

abstract class AbstractFormDto
{
    /** @var array<string, FormField> */
    private array $fields = [];

    /** @var array<string, list<string>> */
    private array $errors = [];

    public function __construct()
    {
        $this->configureFields();
        $this->syncValuesFromProperties();
    }

    abstract protected function configureFields(): void;

    protected function addField(FormField $field): self
    {
        $this->fields[$field->name] = $field;

        return $this;
    }

    public function getField(string $name): ?FormField
    {
        return $this->fields[$name] ?? null;
    }

    /**
     * @return array<string, FormField>
     */
    public function getFields(): array
    {
        return $this->fields;
    }

    /**
     * Hydrate les propriétés du DTO puis synchronise les FormField.
     *
     * @param array<string, mixed> $data
     */
    public function hydrate(array $data): self
    {
        foreach ($data as $key => $value) {
            if (!is_string($key) || !property_exists($this, $key)) {
                continue;
            }

            $this->{$key} = $value;
        }

        $this->syncValuesFromProperties();

        return $this;
    }

    /**
     * Définit la valeur d'un champ précis et met à jour la propriété correspondante si elle existe.
     */
    public function setFieldValue(string $name, mixed $value): self
    {
        if (property_exists($this, $name)) {
            $this->{$name} = $value;
        }

        if (isset($this->fields[$name])) {
            $this->fields[$name]->setValue($value);
        }

        return $this;
    }

    /**
     * Retourne un tableau associatif champ => valeur courante.
     *
     * @return array<string, mixed>
     */
    public function getValues(): array
    {

        return array_map(function ($field) {
            return $field->getValue();
        }, $this->fields);
    }

    /**
     * Valide tous les FormField et agrège les erreurs par nom de champ.
     */
    public function validate(): bool
    {
        $this->errors = [];
        $isValid = true;

        foreach ($this->fields as $name => $field) {
            if (!$field->validate()) {
                $isValid = false;
                $this->errors[$name] = $field->getErrors();
            }
        }

        return $isValid;
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }

    /**
     * @return array<string, list<string>>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * @return list<string>
     */
    public function getFieldErrors(string $name): array
    {
        return $this->errors[$name] ?? [];
    }

    /**
     * Pousse les valeurs des propriétés du DTO vers chaque FormField correspondant.
     */
    public function syncValuesFromProperties(): void
    {
        foreach ($this->fields as $name => $field) {
            if (property_exists($this, $name)) {
                $field->setValue($this->{$name});
            }
        }
    }
}