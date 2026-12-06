<?php

namespace WebApp\Attributes\routeur;
/**
 * Attribut représentant une route http/https
 */
abstract class RouteMapping
{
    public function __construct(
        public string $path,
        public string $httpMethod
    ) {}
}