<?php

namespace WebApp\Attributes\routeur;

#[\Attribute(\Attribute::TARGET_METHOD)]
readonly class PostMapping
{
    public function __construct(public string $path)
    {
    }
}