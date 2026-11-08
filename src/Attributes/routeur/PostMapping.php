<?php

namespace WebApp\Attributes\routeur;

#[\Attribute(\Attribute::TARGET_METHOD)]
class PostMapping extends RouteMapping
{
    public function __construct(string $path)
    {
        parent::__construct($path, "POST");
    }
}