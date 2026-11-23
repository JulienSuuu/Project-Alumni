<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\ValueObject;

final readonly class ReturnTarget
{
    /**
     * @param array<string, string|int|float|bool> $params
     */
    public function __construct(
        public string $controller,
        public string $action,
        public array $params = [],
    ) {}
}