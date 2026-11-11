<?php

namespace WebApp\Attributes\component;


#[\Attribute(\Attribute::TARGET_CLASS)]
interface Component
{
    function getAlias(): ?string;
    function getPriority(): int;
}