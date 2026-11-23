<?php

namespace WebApp\HTML;

use RuntimeException;

class View
{
    public function __construct(
        private readonly string $basePath,
        array $shared = []
    ) {
        $this->shared = $shared;
        $this->shared['view'] = $this;
    }

    /** @var array<string, mixed> */
    private array $shared;
    private array $stylesheets = [];
    private array $scripts = [];

    public function share(string $key, mixed $value): self
    {
        $this->shared[$key] = $value;
        return $this;
    }

    public function addStyle(string $path): void
    {
        $cleanPath = ltrim($path, '/');
        if (!in_array($cleanPath, $this->stylesheets, true)) {
            $this->stylesheets[] = $cleanPath;
        }
    }

    public function addScript(string $script, bool $defer = true, ?string $type = null): void
    {
        $script = ltrim($script, '/');

        if (!str_starts_with($script, 'js/')) {
            $script = 'js/' . $script;
        }

        $script = '/' . $script;

        $typeKey = $type ?? 'default';
        $key = $script . '|' . $typeKey . '|' . ($defer ? 'defer' : 'inline');
        $this->scripts[$key] = $this->buildScriptTag($script, $defer, $type);
    }

    private function buildScriptTag(string $path, bool $defer, ?string $type): string
    {
        $url = htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
        $typeAttr = $type !== null && $type !== ''
            ? sprintf(' type="%s"', htmlspecialchars($type, ENT_QUOTES, 'UTF-8'))
            : '';
        $deferAttr = ($defer && $type !== 'module') ? ' defer' : '';

        return sprintf('<script src="%s"%s%s></script>', $url, $typeAttr, $deferAttr);
    }

    public function renderScripts(): string
    {
        return implode("\n", $this->scripts);
    }

    /**
     * @return array<int, string>
     */
    public function getStyles(): array
    {
        return $this->stylesheets;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function render(string $template, array $params = []): string
    {
        $cleanTemplate = ltrim($template, '/');
        $base = rtrim($this->basePath, '/');
        $file = str_ends_with($cleanTemplate, '.php')
            ? "{$base}/{$cleanTemplate}"
            : "{$base}/{$cleanTemplate}.php";

        if (!is_file($file)) {
            throw new RuntimeException("Module de vue introuvable : {$file}");
        }

        $mergedParams = [...$this->shared, ...$params];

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