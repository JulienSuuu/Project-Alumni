<?php

namespace WebApp\Attributes\routeur;

/**
 * Attribut représentant une route https/https POST
 */
#[\Attribute(\Attribute::TARGET_METHOD)]
class PostMapping extends RouteMapping
{
    public function __construct(string $path)
    {
        parent::__construct($path, "POST");
    }
}