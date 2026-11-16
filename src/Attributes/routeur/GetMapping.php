<?php

namespace WebApp\Attributes\routeur;

/**
 * Attribut représentant une route http/https GET
 */
#[\Attribute(\Attribute::TARGET_METHOD)]
class GetMapping extends RouteMapping
{
    public function __construct(string $path)
    {
        parent::__construct($path, "GET");
    }
}