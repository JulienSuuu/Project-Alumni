<?php

namespace WebApp\Securite\routeur;

use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Modele\DataObject\security\RouteurDTO;

class RoutesLoader
{
    private static ?RoutesLoader $instance = null;
    private string $file = 'routes.php';
    private string $dir = __DIR__ . '/../../../var/cache/';
    private bool $isDebug = true;
    private function __construct() {}

    /**
     * @return RoutesLoader|null
     */
    public static function getInstance(): ?RoutesLoader
    {
        if(is_null(self::$instance)) {
            self::$instance = new RoutesLoader();
        }
        return self::$instance;
    }

    /**
     * @return RouteurDTO[]
     */
    public function load() : array {
        $routes = [];
        $controllerDir = realpath(__DIR__ . "/../../Controlleur");
        if (!$controllerDir || !is_dir($controllerDir)) {
            return [];
        }

        $iterator = new RecursiveIteratorIterator(new \RecursiveDirectoryIterator($controllerDir));

        foreach ($iterator as $file) {
            if ($file->isDir() || $file->getExtension() !== "php" ) {continue;}

            $filePath = $file->getRealPath();

            $relativePath = str_replace([$controllerDir, '.php'], '', $filePath);
            $relativePath = ltrim(str_replace(['/', '\\'], '\\', $relativePath), '\\');

            $class = "WebApp\Controlleur\\".$relativePath;

            if(!class_exists($class)) {continue;}
            $reflection = new ReflectionClass($class);
            $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
            foreach ($methods as $method) {
                $controleur = $class;
                $action = $method->getName();
                $httpMethod = null;
                $path = null;
                $roles = [];
                $etats = [];

                foreach ($method->getAttributes(GetMapping::class) as $attribute) {
                    /**
                     * @var GetMapping $mapping
                     */
                    $mapping = $attribute->newInstance();
                    $path = $mapping->path;
                    $httpMethod = "GET";
                }

                foreach ($method->getAttributes(PostMapping::class) as $attribute) {
                    /**
                     * @var PostMapping $mapping
                     */
                    $mapping = $attribute->newInstance();
                    $path = $mapping->path;
                    $httpMethod = "POST";
                }

                if($path === null) continue;

                foreach ($method->getAttributes(Is_Granted::class) as $attribute) {
                    /**
                     * @var Is_Granted $mapping
                     */
                    $mapping = $attribute->newInstance();
                    $roles = $mapping->roles;
                }

                foreach ($method->getAttributes(RequireStates::class) as $attribute) {
                    /**
                     * @var RequireStates $mapping
                     */
                    $mapping = $attribute->newInstance();
                    $etats = $mapping->etats;
                }

                $routes[$httpMethod][$path] = new RouteurDTO($path, [$controleur, $action], $roles, $etats);
            }

        }
        return $routes;
    }

    /**
     * @param RouteurDTO[] $routes
     * @return void
     */
    private function saveInCache(array $routes): void
    {
        $dir = dirname($this->dir);
        if(!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $code = "<?php\n\nreturn " . var_export($routes, true) . ";\n";
        file_put_contents($this->dir.$this->file, $code);
    }

    /**
     * @return RouteurDTO[]
     */
    private function getFromCache() : array{
        if(!file_exists($this->dir.$this->file) || $this->isDebug) {
            $routes = $this->load();
            $this->saveInCache($routes);
        }
        return require $this->dir.$this->file;
    }

    /**
     * @return RouteurDTO[]
     */
    public static function getRoutes(): array {
        return self::getInstance()->getFromCache();
    }
}