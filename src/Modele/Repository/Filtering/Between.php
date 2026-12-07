<?php

namespace WebApp\Modele\Repository\Filtering;

class Between extends FilterColumn
{
    public function toSql(string $column, callable $nextParam): array
    {
        return $this->buildBetweenSql($column, $nextParam, false, 'OR');
    }

    /**
     * @param callable(string): string $nextParam
     * @return array{0: string, 1: array<string, mixed>}
     */
    protected function buildBetweenSql(
        string $column,
        callable $nextParam,
        bool $negated,
        string $booleanJoin
    ): array {
        $ranges = $this->extractRanges($this->value);
        if ($ranges === []) {
            return ['', []];
        }

        $parts = [];
        $params = [];
        $sqlBetween = $negated ? 'NOT BETWEEN' : 'BETWEEN';

        foreach ($ranges as [$min, $max]) {
            $pMin = $nextParam($this->key . '_min');
            $pMax = $nextParam($this->key . '_max');
            $parts[] = "{$column} {$sqlBetween} {$pMin} AND {$pMax}";
            $params[$pMin] = $min;
            $params[$pMax] = $max;
        }

        return [$this->joinParts($parts, $booleanJoin), $params];
    }

    /**
     * @return list<array{0: string, 1: string}>
     */
    private function extractRanges(mixed $rangeOrList): array
    {
        if (!is_array($rangeOrList)) {
            return [];
        }

        if (isset($rangeOrList['min']) || isset($rangeOrList['max'])) {
            $mins = is_array($rangeOrList['min'] ?? null)
                ? array_values($rangeOrList['min'])
                : [$rangeOrList['min'] ?? null];
            $maxs = is_array($rangeOrList['max'] ?? null)
                ? array_values($rangeOrList['max'])
                : [$rangeOrList['max'] ?? null];

            $count = max(count($mins), count($maxs));
            $rawRanges = [];
            for ($i = 0; $i < $count; $i++) {
                $rawRanges[] = ['min' => $mins[$i] ?? null, 'max' => $maxs[$i] ?? null];
            }
        } elseif (array_is_list($rangeOrList) && isset($rangeOrList[0]) && is_array($rangeOrList[0])) {
            $rawRanges = $rangeOrList;
        } else {
            $rawRanges = [$rangeOrList];
        }

        $valid = [];
        foreach ($rawRanges as $range) {
            if (!is_array($range)) {
                continue;
            }
            $rawMin = $range['min'] ?? ($range[0] ?? null);
            $rawMax = $range['max'] ?? ($range[1] ?? null);

            $min = is_scalar($rawMin) ? trim((string) $rawMin) : '';
            $max = is_scalar($rawMax) ? trim((string) $rawMax) : '';

            if ($min !== '' && $max !== '') {
                $valid[] = [$min, $max];
            }
        }

        return $valid;
    }

    public static function getOperator(): string
    {
        return 'between';
    }
}