<?php

namespace WebApp\Attributes\component;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Controler implements Component
{
    public function __construct(private ?string $alias = null)
    {
    }

    function getAlias(): ?string
    {
        return $this->alias;
    }
}