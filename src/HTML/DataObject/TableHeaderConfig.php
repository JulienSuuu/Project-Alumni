<?php

namespace WebApp\HTML\DataObject;

final readonly class TableHeaderConfig
{
    /**
     * @param array<int, TableHeaderColumn> $columns
     */
    public function __construct(
        public array $columns = [],
        public string $theadClass = 'table-header-custom',
        public string $trClass = '',
    ) {}
}
