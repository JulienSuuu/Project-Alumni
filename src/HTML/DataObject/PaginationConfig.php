<?php

namespace WebApp\HTML\DataObject;

final readonly class PaginationConfig
{
    /**
     * @param array<string, mixed> $queryParams
     * @param array<int, int> $pageSizes
     */
    public function __construct(
        public string $controller,
        public string $action,
        public int $pageActuelle,
        public int $totalPages,
        public int $parPage,
        public int $totalItems,
        public array $queryParams = [],
        public array $pageSizes = [10, 25, 50],
    ) {}

    public function hasPreviousPage(): bool
    {
        return $this->pageActuelle > 1;
    }

    public function hasNextPage(): bool
    {
        return $this->pageActuelle < $this->totalPages;
    }

    public function previousPage(): int
    {
        return max(1, $this->pageActuelle - 1);
    }

    public function nextPage(): int
    {
        return min($this->totalPages, $this->pageActuelle + 1);
    }

    /**
     * @param array<int, string> $filterKeys Clés $_GET à conserver (ex. ['recherche', 'role'])
     * @param array<int, int> $pageSizes
     */
    public static function fromRequest(
        string $controller,
        string $action,
        int $totalItems,
        array $filterKeys = [],
        int $defaultParPage = 10,
        array $pageSizes = [10, 25, 50],
    ): self {
        $safeTotalItems = max(0, $totalItems);
        $parPage = max(1, (int) ($_GET['parPage'] ?? $defaultParPage));
        $totalPages = max(1, (int) ceil($safeTotalItems / $parPage));
        $requestedPage = max(1, (int) ($_GET['page'] ?? 1));
        $pageActuelle = min($requestedPage, $totalPages);

        $queryParams = [];

        foreach ($filterKeys as $key) {
            if (!isset($_GET[$key])) {
                continue;
            }

            $raw = $_GET[$key];

            if (is_array($raw)) {
                $cleaned = self::deleteEmptyValues($raw);
                if ($cleaned !== []) {
                    $queryParams[$key] = $cleaned;
                }
                continue;
            }

            if (is_scalar($raw)) {
                $value = trim((string) $raw);
                if ($value !== '') {
                    $queryParams[$key] = $value;
                }
            }
        }

        return new self(
            controller: $controller,
            action: $action,
            pageActuelle: $pageActuelle,
            totalPages: $totalPages,
            parPage: $parPage,
            totalItems: $safeTotalItems,
            queryParams: $queryParams,
            pageSizes: $pageSizes,
        );
    }

    /**
     * @param array $values
     * @return array
     */
    private static function deleteEmptyValues(array $values): array
    {
        $result = [];

        foreach ($values as $k => $v) {
            if (is_array($v)) {
                $nested = self::deleteEmptyValues($v);
                if ($nested !== []) {
                    $result[$k] = $nested;
                }
                continue;
            }

            if ($v !== null && trim((string) $v) !== '') {
                $result[$k] = is_string($v) ? trim($v) : $v;
            }
        }

        return $result;
    }
}