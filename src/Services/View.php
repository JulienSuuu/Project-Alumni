<?php

namespace WebApp\Services;

use RuntimeException;

class View
{
    public function __construct(
        private readonly string $basePath
    ) {}

    /** @var array<string, mixed> */
    private array $shared = [];

    public function share(string $key, mixed $value): self
    {
        $this->shared[$key] = $value;
        return $this;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function render(string $template, array $params = []): string
    {
        $file = rtrim($this->basePath, '/') . '/' . ltrim($template, '/');

        if (!is_file($file)) {
            throw new RuntimeException("Module de vue introuvable : {$file}");
        }

        $mergedParams = [...$this->shared, ...$params];
        $mergedParams['view'] ??= $this;

        $renderer = static function (string $__file, array $__params): string {
            extract($__params, EXTR_SKIP);
            ob_start();
            require $__file;
            return (string) ob_get_clean();
        };

        return $renderer($file, $mergedParams);
    }

    /**
     * @param array $items
     * @param array<string, mixed> $extraParams
     */
    public function renderEach(
        string $template,
        iterable $items,
        string $itemVar = 'item',
        array $extraParams = [],
        string $separator = ''
    ): string {
        $chunks = [];

        foreach ($items as $key => $item) {
            $chunks[] = $this->render($template, [
                ...$extraParams,
                $itemVar => $item,
                'key' => $key,
            ]);
        }

        return implode($separator, $chunks);
    }
}