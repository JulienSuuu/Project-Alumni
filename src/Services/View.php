<?php

namespace WebApp\Services;

use RuntimeException;

class View
{
    public function __construct(
        private readonly string $basePath
    ) {}

    /**
     *
     * @param string $template
     * @param array<string, mixed> $params
     * @return string
     */
    public function render(string $template, array $params = []): string
    {
        $file = rtrim($this->basePath, '/') . '/' . ltrim($template, '/');

        if (!is_file($file)) {
            throw new RuntimeException("Module de vue introuvable : {$file}");
        }

        $params['view'] ??= $this;

        $renderer = static function (string $__file, array $__params): string {
            extract($__params, EXTR_SKIP);
            ob_start();
            require $__file;
            return (string) ob_get_clean();
        };

        return $renderer($file, $params);
    }
}