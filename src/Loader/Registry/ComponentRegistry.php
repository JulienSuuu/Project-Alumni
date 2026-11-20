<?php

namespace WebApp\Loader\Registry;

use WebApp\Attributes\component\Component;
use WebApp\Attributes\InjectArray;
use WebApp\Lib\ConfigParser;
use WebApp\Loader\ComponentLoader;
use WebApp\Securite\Handler\base\HandlerInterface;

/**
 * Classe enregistrant en cache les {@see Component} de l'application
 */
#[\WebApp\Attributes\component\Registry]
readonly class ComponentRegistry implements Registry
{

    private bool $isDebug;

    /**
     * @param string $srcPath le chemin à analyser
     * @param string $cacheDir le dossier du cache
     */
    public function __construct(private string $srcPath, private string $cacheDir)
    {
        $this->isDebug=ConfigParser::getInstance()->isDebug();
    }

    /**
     * Met à jour le cache si le mode debug est activé
     * Récupère le tableau visé par l'attribut {@see InjectArray}
     * @param string $targetInterface
     * @return array
     */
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