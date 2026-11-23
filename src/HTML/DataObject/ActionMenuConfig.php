<?php

namespace WebApp\HTML\DataObject;

final class ActionMenuConfig
{
    /** @param ActionItemConfig[] $items */
    public function __construct(
        public readonly array $items,
    ) {}
}