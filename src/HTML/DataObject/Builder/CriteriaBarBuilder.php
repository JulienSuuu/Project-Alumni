<?php

namespace WebApp\HTML\DataObject\Builder;

use WebApp\HTML\DataObject\CriteriaBarConfig;

class CriteriaBarBuilder
{
    private string $formSelector = 'form';

    /** @var array<string, string> */
    private array $fields = [];

    /** @var array<string, string> */
    private array $operators = [
        'equals' => 'Égal à (=)',
        'not_equals' => 'Différent de (!=)',
        'inf' => 'Inférieur à (<)',
        'sup' => 'Supérieur à (>)',
        'between' => 'Entre (min et max)',
    ];

    /** @var array<string, array<string, string>> */
    private array $fieldOperators = [];

    public static function create(string $formSelector = 'form'): self
    {
        $instance = new self();
        $instance->formSelector = $formSelector;
        return $instance;
    }

    public function forForm(string $formSelector): self
    {
        $this->formSelector = $formSelector;
        return $this;
    }

    /**
     * @param string[]|null $allowedOperatorKeys Si null, utilise tous les opérateurs par défaut
     */
    public function addField(string $key, string $label, ?array $allowedOperatorKeys = null): self
    {
        $this->fields[$key] = $label;

        if ($allowedOperatorKeys !== null) {
            $this->fieldOperators[$key] = array_intersect_key(
                $this->operators,
                array_flip($allowedOperatorKeys)
            );
        }

        return $this;
    }

    /**
     * @param array<string, string> $fields [clé => libellé]
     */
    public function withFields(array $fields): self
    {
        $this->fields = $fields;
        return $this;
    }

    /**
     * @param array<string, string> $operators [opérateur => libellé]
     */
    public function withOperators(array $operators): self
    {
        $this->operators = $operators;
        return $this;
    }

    public function build(): CriteriaBarConfig
    {
        $resolvedFieldOperators = [];
        foreach (array_keys($this->fields) as $key) {
            $resolvedFieldOperators[$key] = $this->fieldOperators[$key] ?? $this->operators;
        }

        return new CriteriaBarConfig(
            formSelector: $this->formSelector,
            fields: $this->fields,
            defaultOperators: $this->operators,
            fieldOperators: $resolvedFieldOperators,
        );
    }
}