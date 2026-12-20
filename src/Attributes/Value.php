<?php

namespace WebApp\Attributes;
use Attribute;

/**
 * Attribut spécifiant une valeur de configuration dans ConfigApp.ini à injecter
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
readonly class Value
{
    public function __construct(
        public string $key,
    ) {}
}