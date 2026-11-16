<?php

namespace WebApp\Loader;

use WebApp\Attributes\component\Component;
use WebApp\Attributes\component\Loader;

#[Loader]
class ComponentLoader
{
    /**
     * Scanne le dossier et retourne une map globale par interface et trié selon la priorité de cette classe
     */
    public function scan(string $srcPath): array
    {
        $map = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($srcPath));

        foreach ($iterator as $file) {
            if ($file->isDir() || $file->getExtension() !== 'php') {
                continue;
            }

            $className = $this->extractClassNameFromFile($file->getPathname());

            if ($className && class_exists($className)) {
                $reflection = new \ReflectionClass($className);

                if ($reflection->isInterface()) {
                    continue;
                }

                $attributes = $reflection->getAttributes(Component::class, \ReflectionAttribute::IS_INSTANCEOF);
                if (empty($attributes)) {
                    continue;
                }

                $priority = 0;
                foreach ($attributes as $attr) {
                    $instance = $attr->newInstance();
                    $priority = $instance->getPriority();
                }

                $contracts = $reflection->getInterfaces();

                $parent = $reflection->getParentClass();
                while ($parent !== false) {
                    $contracts[$parent->getName()] = $parent;
                    $parent = $parent->getParentClass();
                }

                foreach ($contracts as $contractName => $contractReflection) {
                    if (!isset($map[$contractName])) {
                        $map[$contractName] = [];
                    }

                    $alreadyExists = false;
                    foreach ($map[$contractName] as $item) {
                        if ($item['class'] === $className) {
                            $alreadyExists = true;
                            break;
                        }
                    }

                    if (!$alreadyExists) {
                        $map[$contractName][] = [
                            'class' => $className,
                            'priority' => $priority
                        ];
                    }
                }
            }
        }

        foreach ($map as $contractName => &$implementations) {
            usort($implementations, function ($a, $b) {
                return $b['priority'] <=> $a['priority'];
            });

            $implementations = array_column($implementations, 'class');
        }
        unset($implementations);

        return $map;
    }

    /**
     * Méthode utilitaire permettant de récupérer le nom complet d'une classe ou d'une interface
     * à partir d'un fichier PHP en analysant ses tokens, avec ou sans namespace.
     * @param string $path Le chemin vers le fichier PHP à analyser.
     * @return string|null Le nom complet de la classe (ex: "WebApp\Controleur\AdminControleur") ou null si aucune classe n'est trouvée.
     */
    private function extractClassNameFromFile(string $path): ?string
    {
        $content = file_get_contents($path);
        $tokens = token_get_all($content);
        $namespace = '';
        $class = '';

        for ($i = 0; count($tokens) > $i; $i++) {
            if ($tokens[$i][0] === T_NAMESPACE) {
                for ($j = $i + 1; count($tokens) > $j; $j++) {
                    if ($tokens[$j][0] === T_NAME_QUALIFIED || $tokens[$j][0] === T_STRING) {
                        $namespace .= $tokens[$j][1];
                    } else if ($tokens[$j] === ';') { break; }
                }
            }
            if ($tokens[$i][0] === T_CLASS || $tokens[$i][0] === T_INTERFACE) {
                for ($j = $i + 1; count($tokens) > $j; $j++) {
                    if ($tokens[$j][0] === T_STRING) {
                        $class = $tokens[$j][1];
                        break;
                    }
                }
                break;
            }
        }

        return $class ? ($namespace ? $namespace . '\\' . $class : $class) : null;
    }
}