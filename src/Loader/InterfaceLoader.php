<?php

namespace WebApp\Loader;

use WebApp\Attributes\component\Component;
use WebApp\Attributes\component\Loader;

#[Loader]
class InterfaceLoader
{
    /**
     * Scanne le dossier et retourne une map globale :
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

                $hasComponentAttribute = !empty(
                $reflection->getAttributes(Component::class, \ReflectionAttribute::IS_INSTANCEOF)
                );

                if (!$hasComponentAttribute) {
                    continue;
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

                    if (!in_array($className, $map[$contractName], true)) {
                        $map[$contractName][] = $className;
                    }
                }
            }
        }

        return $map;
    }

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