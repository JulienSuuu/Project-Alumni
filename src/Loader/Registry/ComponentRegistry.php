<?php

namespace WebApp\Loader\Registry;

use WebApp\Loader\ComponentLoader;
use WebApp\Securite\Handler\base\HandlerInterface;

#[\WebApp\Attributes\component\Registry]
readonly class ComponentRegistry implements Registry
{
    public function __construct(private bool $isDebug, private string $srcPath, private string $cacheDir)
    {}

    public function resolve(string $targetInterface = HandlerInterface::class): array {
        $cacheFile = $this->cacheDir . '/components_map.php';

        if (!$this->isDebug && file_exists($cacheFile)) {
            $map = require $cacheFile;
            return $map[$targetInterface] ?? [];
        }

        $loader = new ComponentLoader();
        $map = $loader->scan($this->srcPath);


        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
        file_put_contents($cacheFile, '<?php return ' . var_export($map, true) . ';');


        return $map[$targetInterface] ?? [];
    }

}