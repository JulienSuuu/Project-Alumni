<?php

namespace WebApp\Modele\Repository\Filtering;

abstract class FilterColumn
{
    /** @var array<string, mixed> */
    protected array $options = [];

    public function __construct(
        protected string $key,
        protected mixed $value,
        array $options = []
    ) {
        $this->options = $options;
    }

    /**
     * @param array<string, mixed> $options
     */
    public static function on(string $key, mixed $value, array $options = []): static
    {
        return new static($key, $value, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function applyOptions(array $options): static
    {
        $this->options = array_merge($this->options, $options);
        return $this;
    }

    public static function supports(string $operator): bool
    {
        return static::getOperator() === $operator;
    }


    abstract public static function getOperator(): string;

    /**
     * @param callable(string): string $nextParam Génère un nom de paramètre unique (ex. ":role_1")
     * @return array{0: string, 1: array<string, mixed>} [sqlFragment, params]
     */
    abstract public function toSql(string $column, callable $nextParam): array;

    /**
     * @param list<string> $parts
     */
    protected function joinParts(array $parts, string $booleanJoin): string
    {
        if ($parts === []) {
            return '';
        }

        return count($parts) === 1
            ? $parts[0]
            : '(' . implode(" {$booleanJoin} ", $parts) . ')';
    }

    /**
     * @return list<mixed>
     */
    protected function normalizeScalarList(mixed $value): array
    {
        $items = is_array($value) ? $value : [$value];
        $clean = [];

        foreach ($items as $item) {
            if ($item === null || $item === '' || is_array($item)) {
                continue;
            }
            $clean[] = $item;
        }

        return $clean;
    }
}