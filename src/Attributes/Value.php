<?php

namespace WebApp\Attributes;
use Attribute;

#[Attribute(Attribute::TARGET_PARAMETER)]
readonly class Value
{
    public function __construct(
        public string $key,
    ) {}
}