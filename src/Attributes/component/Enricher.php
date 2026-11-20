<?php

namespace WebApp\Attributes\component;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Enricher implements Component
{
    public function __construct(private ?string $alias = null, private int $priority = 0)
    {
    }

    function getAlias(): ?string
    {
        return $this->alias;
    }

    function getPriority(): int
    {
        return $this->priority;
    }
}