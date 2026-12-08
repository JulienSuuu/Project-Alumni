<?php

namespace WebApp\Modele\Repository\Filtering;

abstract class FilterColumn
{
    public function __construct(
        public readonly string $key,
        public readonly mixed $value,
    ) {}

    public static function on(string $column, mixed $value): static {
        return new static($column, $value);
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