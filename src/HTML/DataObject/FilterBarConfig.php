<?php

namespace WebApp\HTML\DataObject;

final readonly class FilterBarConfig
{
    /**
     * @param array<int, SelectFilter> $selects
     */
    public function __construct(
        public string $controller,
        public string $action,
        public int $parPage = 10,
        public string $searchName = 'recherche',
        public string $searchPlaceholder = 'Rechercher...',
        public ?string $searchAriaLabel = null,
        public string $searchValue = '',
        public array $selects = [],
        public string $submitLabel = 'Filtrer',
        public ?string $flashPath = null,
    ) {}

    public function resolvedSearchAriaLabel(): string
    {
        return $this->searchAriaLabel ?? $this->searchPlaceholder;
    }
}