<?php

namespace WebApp\HTML\DataObject;

final readonly class TableHeaderColumn
{
    public function __construct(
        public string $label,
        public ?string $sortUrl = null,
        public string $sortIconHtml = '',
        public string $alignClass = 'has-text-centered',
        public string $extraClass = '',
        public string $style = '',
    ) {}
}