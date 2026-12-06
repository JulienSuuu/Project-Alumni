<?php

declare(strict_types=1);

namespace WebApp\Modele\Repository\Mapping;

final readonly class TableSchema
{
    /**
     * @param string[] $insertColumns
     * @param string[] $updateColumns
     */
    public function __construct(
        public string $table,
        public string $primaryKey,
        public array $insertColumns,
        public array $updateColumns,
    ) {}
}