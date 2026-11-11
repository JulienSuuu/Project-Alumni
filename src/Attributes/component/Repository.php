<?php

namespace WebApp\Attributes\component;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Repository implements Component
{
    public function __construct(private ?string $alias = null, private int $priority = 0)
    {
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    function getAlias(): ?string
    {
        return $this->alias;
    }
}