<?php

namespace WebApp\Attributes\component;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Validator implements Component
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