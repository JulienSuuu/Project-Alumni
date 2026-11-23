<?php

namespace WebApp\HTML\DataObject;

final readonly class SelectFilter
{
    /**
     * @param array<string, string> $options
     */
    public function __construct(
        public string $name,
        public string $placeholder,
        public array $options,
        public string $value = '',
        public ?string $ariaLabel = null,
    ) {}

    public function resolvedAriaLabel(): string
    {
        return $this->ariaLabel ?? $this->placeholder;
    }

    public static function fromRequest(
        string $name,
        string $placeholder,
        array $options,
        ?string $ariaLabel = null,
    ): self {
        $value = isset($_GET[$name]) && is_scalar($_GET[$name])
            ? trim((string) $_GET[$name])
            : '';

        return new self(
            name: $name,
            placeholder: $placeholder,
            options: $options,
            value: $value,
            ariaLabel: $ariaLabel,
        );
    }
}