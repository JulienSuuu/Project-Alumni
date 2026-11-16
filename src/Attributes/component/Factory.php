<?php

namespace WebApp\Attributes\component;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Factory implements Component
{

    function getAlias(): ?string
    {
        return null;
    }

    function getPriority(): int
    {
        return 0;
    }
}