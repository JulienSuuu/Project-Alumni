<?php

declare(strict_types=1);

namespace WebApp\HTML\DataObject\Builder;

use WebApp\HTML\DataObject\CriteriaBarConfig;
use WebApp\Modele\Repository\config\CriteriaConfigInterface;


class CriteriaBarBuilder
{
    public static array $EQUALS_OPERATORS_GROUP = ['equals', 'not_equals'];
    public static string $EQUALS = 'equals';
    public static string  $NOT_EQUALS = 'not_equals';
    public static string  $INFERIOR = 'inf';
    public static string  $SUPERIOR = 'sup';
    public static string $BETWEEN = 'between';

    private array $fieldTypes = [];
    private array $fieldConstraints = [];


    private string $formSelector = 'form';

    private string $title = 'Critères';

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

    /**
     * @var list<array<string, mixed>>
     */
    private array $optionGroups = [];

    /**
     * @var list<array{field: string, operator: string, value: string, label?: string}>
     */
    private array $activeCriteria = [];

    private string $searchLabel = 'Valeur';

    private string $searchPlaceholder = 'Saisir un critère...';

    private string $addButtonLabel = 'Ajouter';

    private string $submitButtonLabel = 'Appliquer';

    private string $resetUrl = '';

    private string $maxHeight = '75vh';

    public static function create(string $formSelector = 'form'): static
    {
        $instance = new static();
        $instance->formSelector = $formSelector;
        return $instance;
    }

    public function forForm(string $formSelector): static
    {
        $this->formSelector = $formSelector;

        return $this;
    }

    public function withTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @param string[]|null $allowedOperatorKeys
     */
    public function addField(string $key, string $label, ?array $allowedOperatorKeys = null, string $typeField = "text", array $constraints = []): static
    {

        $this->fieldTypes[$key] = $typeField;
        $this->fields[$key] = $label;

        if ($allowedOperatorKeys !== null) {
            $this->fieldOperators[$key] = array_intersect_key(
                $this->operators,
                array_flip($allowedOperatorKeys)
            );
        }

        if ($constraints !== []) {
            $this->fieldConstraints[$key] = $constraints;
        }

        return $this;
    }

    /**
     * Option rapide unique (ex: "Comptes vérifiés").
     */
    public function addOption(
        string $value,
        string $label,
        string $field,
        string $operator = 'equals',
        ?int $count = null,
    ): static {
        $this->optionGroups[] = [
            'type' => 'single',
            'value' => $value,
            'label' => $label,
            'field' => $field,
            'operator' => $operator,
            'count' => $count,
        ];

        return $this;
    }

    public function addDateField(
        string $key,
        string $label,
        ?array $allowedOperatorKeys = null,
        string $inputType = 'date',
        array $constraints = []
    ): static {
        $fieldType = in_array($inputType, ['date', 'datetime-local'], true) ? $inputType : 'date';
        return $this->addField($key, $label, $allowedOperatorKeys, $fieldType, $constraints );
    }

    /**
     * Groupe d'options sous forme de liste (ex: liste des rôles, états, promotions).
     *
     * @param array<string|int, string> $items [valeur => libellé]
     * @param list<string|int> $selected Valeurs déjà cochées
     */
    public function addOptionList(
        string $groupLabel,
        string $field,
        array $items,
        string $operator = 'equals',
        array $selected = [],
        bool $multiple = true,
    ): static {
        $this->optionGroups[] = [
            'type' => 'list',
            'groupLabel' => $groupLabel,
            'field' => $field,
            'operator' => $operator,
            'items' => $items,
            'selected' => $selected,
            'multiple' => $multiple,
        ];

        return $this;
    }

    /**
     * @param list<array{field: string, operator: string, value: string, label?: string}> $criteria
     */
    public function withActiveCriteria(array $criteria): static
    {
        $this->activeCriteria = $criteria;

        return $this;
    }

    public function withSearchTexts(
        string $label = 'Valeur',
        string $placeholder = 'Saisir un critère...',
        string $addButtonLabel = 'Ajouter',
        string $submitButtonLabel = 'Appliquer',
    ): static {
        $this->searchLabel = $label;
        $this->searchPlaceholder = $placeholder;
        $this->addButtonLabel = $addButtonLabel;
        $this->submitButtonLabel = $submitButtonLabel;

        return $this;
    }

    public function withResetUrl(string $resetUrl): static
    {
        $this->resetUrl = $resetUrl;

        return $this;
    }

    public function withMaxHeight(string $maxHeight): static
    {
        $this->maxHeight = $maxHeight;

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
            title: $this->title,
            fields: $this->fields,
            fieldTypes: $this->fieldTypes,
            fieldConstraints: $this->fieldConstraints,
            defaultOperators: $this->operators,
            fieldOperators: $resolvedFieldOperators,
            options: $this->optionGroups,
            activeCriteria: $this->activeCriteria,
            searchLabel: $this->searchLabel,
            searchPlaceholder: $this->searchPlaceholder,
            addButtonLabel: $this->addButtonLabel,
            submitButtonLabel: $this->submitButtonLabel,
            resetUrl: $this->resetUrl,
            maxHeight: $this->maxHeight,
        );
    }
}