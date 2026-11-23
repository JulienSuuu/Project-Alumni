<?php

namespace WebApp\HTML\DataObject\Builder;

use WebApp\HTML\DataObject\FilterBarConfig;
use WebApp\HTML\DataObject\SelectFilter;

final class FilterBarBuilder
{
    private int $parPage = 10;
    private string $searchName = 'recherche';
    private string $searchPlaceholder = 'Rechercher...';
    private ?string $searchAriaLabel = null;
    private string $searchValue = '';
    private bool $searchValueSet = false;

    /** @var array<int, SelectFilter> */
    private array $selects = [];

    private string $submitLabel = 'Filtrer';
    private ?string $flashPath = null;

    public function __construct(
        private readonly string $controller,
        private readonly string $action,
    ) {}

    public static function create(string $controller, string $action): self
    {
        return new self($controller, $action);
    }

    public function withParPage(int $parPage): self
    {
        $this->parPage = max(1, $parPage);
        return $this;
    }

    public function withSearch(
        string $placeholder,
        ?string $ariaLabel = null,
        string $name = 'recherche',
        ?string $value = null,
    ): self {
        $this->searchName = $name;
        $this->searchPlaceholder = $placeholder;
        $this->searchAriaLabel = $ariaLabel;

        if ($value !== null) {
            $this->searchValue = $value;
            $this->searchValueSet = true;
        }

        return $this;
    }

    /**
     * @param array<string, string> $options
     */
    public function addSelect(
        string $name,
        string $placeholder,
        array $options,
        ?string $value = null,
        ?string $ariaLabel = null,
    ): self {
        if ($value !== null) {
            $this->selects[] = new SelectFilter(
                name: $name,
                placeholder: $placeholder,
                options: $options,
                value: $value,
                ariaLabel: $ariaLabel,
            );
            return $this;
        }

        $this->selects[] = SelectFilter::fromRequest(
            name: $name,
            placeholder: $placeholder,
            options: $options,
            ariaLabel: $ariaLabel,
        );

        return $this;
    }

    public function withSubmitLabel(string $label): self
    {
        $this->submitLabel = $label;
        return $this;
    }

    public function withFlash(?string $flashPath): self
    {
        $this->flashPath = $flashPath;
        return $this;
    }

    public function build(): FilterBarConfig
    {
        $resolvedSearchValue = $this->searchValueSet
            ? $this->searchValue
            : (isset($_GET[$this->searchName]) && is_scalar($_GET[$this->searchName])
                ? trim((string) $_GET[$this->searchName])
                : '');

        return new FilterBarConfig(
            controller: $this->controller,
            action: $this->action,
            parPage: $this->parPage,
            searchName: $this->searchName,
            searchPlaceholder: $this->searchPlaceholder,
            searchAriaLabel: $this->searchAriaLabel,
            searchValue: $resolvedSearchValue,
            selects: $this->selects,
            submitLabel: $this->submitLabel,
            flashPath: $this->flashPath,
        );
    }
}