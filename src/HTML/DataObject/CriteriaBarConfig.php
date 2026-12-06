<?php

declare(strict_types=1);

namespace WebApp\HTML\DataObject;

/**
 * @phpstan-type CriteriaOption array{
 *     value: string,
 *     label: string,
 *     field?: string,
 *     operator?: string,
 *     count?: int
 * }
 * @phpstan-type ActiveCriterion array{
 *     field: string,
 *     operator: string,
 *     value: string,
 *     label?: string
 * }
 */
final readonly class CriteriaBarConfig
{
    /**
     * @param array<string, string> $fields [clé => libellé]
     * @param array<string, string> $defaultOperators [opérateur => libellé]
     * @param array<string, array<string, string>> $fieldOperators [champ => [opérateur => libellé]]
     * @param list<CriteriaOption> $options Liste d'options rapides
     * @param list<ActiveCriterion> $activeCriteria Critères déjà actifs
     */
    public function __construct(
        public string $formSelector = 'form',
        public string $title = 'Critères',
        public array $fields = [],
        public array $fieldTypes = [],
        public array $fieldConstraints = [],
        public array $defaultOperators = [],
        public array $fieldOperators = [],
        public array $options = [],
        public array $activeCriteria = [],
        public string $searchLabel = 'Valeur',
        public string $searchPlaceholder = 'Saisir un critère...',
        public string $addButtonLabel = 'Ajouter',
        public string $submitButtonLabel = 'Appliquer',
        public string $resetUrl = '',
        public string $maxHeight = '70vh',
    ) {}
}