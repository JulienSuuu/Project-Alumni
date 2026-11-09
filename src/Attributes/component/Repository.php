<?php

namespace WebApp\Attributes\component;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Repository implements Component
{
    public function __construct(private ?string $alias = null)
    {
    }

    function getAlias(): ?string
    {
        return $this->alias;
    }
}