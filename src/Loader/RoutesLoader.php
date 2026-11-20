<?php

namespace WebApp\Loader;

use PSpell\Config;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use WebApp\Attributes\component\Loader;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Attributes\routeur\RouteMapping;
use WebApp\Lib\ConfigParser;
use WebApp\Modele\DataObject\security\RouteurDTO;

#[Loader]
/**
 *  Charge ou crée au besoin les routes accessibles d'une application MVC
 */
class RoutesLoader
{
    private static ?RoutesLoader $instance = null;
    private string $file = 'routes.php';
    private string $dir = __DIR__ . '/../../var/cache/';
    private bool $isDebug = true;
    private function __construct() {
        $this->isDebug=ConfigParser::getInstance()->isDebug();
    }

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
     * Récupère la classe du contrôleur du fichier courant de la boucle dans {@link RoutesLoader::load()}
     *
     * @param \SplFileInfo $file Le fichier se trouvant dans le package Controleur
     * @param string $controllerDir Le chemin du package Controleur
     * @return string La classe du contrôleur (qu'il existe ou non)
     */
    private function getClass(mixed $file, string $controllerDir) : string {
        $filePath = $file->getRealPath();

        $relativePath = str_replace([$controllerDir, '.php'], '', $filePath);
        $relativePath = ltrim(str_replace(['/', '\\'], '\\', $relativePath), '\\');

        return "WebApp\Controlleur\\".$relativePath;
    }

    /**
     * Récupère les rôles autorisés si l'attribut {@link Is_Granted} est ajouté à la classe
     * @param ReflectionClass $reflection
     * @return string[]
     */
    private function computeClassRoles(ReflectionClass $reflection) : array {
        $rolesClasse = [];
        foreach ($reflection->getAttributes(Is_Granted::class, \ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
            $rolesClasse = $attribute->newInstance()->roles;
        }

        return $rolesClasse;
    }

    /**
     * Récupère les états autorisés si l'attribut {@link RequireStates} est ajouté à la classe
     * @param ReflectionClass $reflection
     * @return string[]
     */
    private function computeClassStates(ReflectionClass $reflection) : array {
        $etatsClasse = [];
        foreach ($reflection->getAttributes(RequireStates::class, \ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
            $etatsClasse = $attribute->newInstance()->etats;
        }
        return $etatsClasse;
    }

    /**
     * Scanne le dossier des contrôleurs, extrait les attributs de routage et de sécurité.
     * @return RouteurDTO[][] le tableau de routage de l'application
     */
    public function load() : array {
        $routes = [];
        $controllerDir = realpath(__DIR__ . "/../Controlleur");
        if (!$controllerDir || !is_dir($controllerDir)) {
            return [];
        }

        $iterator = new RecursiveIteratorIterator(new \RecursiveDirectoryIterator($controllerDir));

        foreach ($iterator as $file) {
            if ($file->isDir() || $file->getExtension() !== "php" ) {continue;}

            $class = $this->getClass($file, $controllerDir);

            if(!class_exists($class)) {continue;}
            $reflection = new ReflectionClass($class);
            $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);

            $rolesClasse = $this->computeClassRoles($reflection);
            $etatsClasse = $this->computeClassStates($reflection);

            foreach ($methods as $method) {
                $controleur = $class;
                $action = $method->getName();
                $httpMethod = null;
                $path = null;
                $rolesMethode = [];
                $etatsMethode = [];

                foreach ($method->getAttributes(RouteMapping::class, \ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
                    /**
                     * @var GetMapping $mapping
                     */
                    $mapping = $attribute->newInstance();
                    $path = $mapping->path;
                    $httpMethod = $mapping->httpMethod;
                }

                if($path === null) continue;

                foreach ($method->getAttributes(Is_Granted::class, \ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
                    /**
                     * @var Is_Granted $mapping
                     */
                    $mapping = $attribute->newInstance();
                    $rolesMethode = $mapping->roles;
                }

                foreach ($method->getAttributes(RequireStates::class, \ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
                    /**
                     * @var RequireStates $mapping
                     */
                    $mapping = $attribute->newInstance();
                    $etatsMethode = $mapping->etats;
                }

                $roles = !empty($rolesMethode) ? $rolesMethode : $rolesClasse;
                $etats = !empty($etatsMethode) ? $etatsMethode : $etatsClasse;

                $routes[$httpMethod][$path] = new RouteurDTO($path, [$controleur, $action], $roles, $etats);
            }

        }
        return $routes;
    }

    /**
     * Sauvegarde le routage dans un fichier
     * @param RouteurDTO[][] $routes
     * @return void
     */
    private function saveInCache(array $routes): void
    {
        if(!is_dir($this->dir)) {
            mkdir($this->dir, 0755, true);
        }
        $code = "<?php\n\nreturn " . var_export($routes, true) . ";\n";
        file_put_contents($this->dir.$this->file, $code);
    }

    /**
     * Récupère le routage du fichier ou si le fichier n'existe pas (ou mode débug), charge le routage et le sauvegarde
     * @return RouteurDTO[][]
     */
    private function getFromCache() : array{
        if(!file_exists($this->dir.$this->file) || $this->isDebug) {
            $routes = $this->load();
            $this->saveInCache($routes);
        }
        return require $this->dir.$this->file;
    }

    /**
     * @return RouteurDTO[][]
     */
    public static function getRoutes(): array {
        return self::getInstance()->getFromCache();
    }
}