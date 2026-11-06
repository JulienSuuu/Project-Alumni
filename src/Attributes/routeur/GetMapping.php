<?php

namespace WebApp\Attributes\routeur;

#[\Attribute(\Attribute::TARGET_METHOD)]
readonly class GetMapping
{
    public function __construct(public string $path)
    {}
}