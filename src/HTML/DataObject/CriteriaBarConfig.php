<?php

namespace WebApp\HTML\DataObject;

readonly class CriteriaBarConfig
{
    /**
     * @param array<string, string> $fields [clé_filtre => libellé_affiché]
     * @param array<string, string> $defaultOperators [clé_opérateur => libellé_affiché]
     * @param array<string, array<string, string>> $fieldOperators [clé_filtre => [clé_opérateur => libellé_affiché]]
     */
    public function __construct(
        public string $formSelector,
        public array $fields,
        public array $defaultOperators,
        public array $fieldOperators = [],
    ) {}
}