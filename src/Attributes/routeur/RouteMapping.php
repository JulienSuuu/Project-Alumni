<?php

namespace WebApp\Attributes\routeur;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
abstract class RouteMapping
{
    public function __construct(
        public string $path,
        public string $httpMethod
    ) {}
}