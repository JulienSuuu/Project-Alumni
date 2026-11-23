<?php

namespace WebApp\Loader;

use Exception;
use ReflectionClass;
use ReflectionParameter;
use WebApp\Attributes\component\Loader;
use WebApp\Attributes\Inject;
use WebApp\Attributes\InjectArray;
use WebApp\Attributes\Value;
use WebApp\Lib\ConfigParser;
use WebApp\Loader\Registry\ComponentRegistry;
use WebApp\Loader\Registry\Registry;

#[Loader]
class ServiceLoader
{
    /** @var array<string, object> */
    private array $instances;

    /** @var array<string, bool> */
    private array $building = [];

    public function __construct(){
        $this->instances = [];
        $this->instances[self::class] = $this;
    }

    public function set(string $id, object $service): void
    {
        $this->instances[$id] = $service;
    }

    /**
     * Récupère l'instance stocké ou généré par reflection
     * @throws \ReflectionException
     * @throws \Exception
     */
    public function get(string $className): object
    {
        if (interface_exists($className)) {
            $className = $this->resolveInterfaceToConcrete($className);
        }

        if (isset($this->instances[$className])) {
            return $this->instances[$className];
        }

        if (isset($this->building[$className])) {
            throw new Exception("Dépendance cyclique sur la classe '{$className}'.");
        }

        $this->building[$className] = true;

        $instance = $this->reflection($className);
        $this->instances[$className] = $instance;

        return $instance;
    }

    /**
     * Méthode de dernier recours si {@see Inject} n'est pas spécifié renvois la classe la plus prioritaire
     * @param string $interfaceName
     * @return string
     * @throws \ReflectionException
     */
    private function resolveInterfaceToConcrete(string $interfaceName): string
    {
        /**
         * @var ComponentRegistry $registry
         */
        $registry = $this->get(ComponentRegistry::class);
        $interfaces = $registry->resolve($interfaceName);
        return $interfaces[0];
    }

    /**
     * Instancie par réflection une classe ou une primitive et injecte ses dépendances par récursion
     * @param string $className
     * @return object
     * @throws \ReflectionException
     * @throws Exception
     */
    private function reflection(string $className): object {
        $reflection = new ReflectionClass($className);
        if (!$reflection->isInstantiable()) {
            throw new Exception("La classe {$className} n'est pas instanciable.");
        }

        $constructor = $reflection->getConstructor();

        if($constructor === null){
            return new $className();
        }

        $parameters = $constructor->getParameters();
        $dependencies = [];

        foreach ($parameters as $parameter) {
            $type = $parameter->getType();

            if ($type === null) {
                throw new Exception("Impossible de résoudre le paramètre '{$parameter->getName()}' dans {$className} (pas de type hint)");
            }

            $valueAttributes = $parameter->getAttributes(Value::class);
            if (!empty($valueAttributes)) {
                /** @var Value $valueAttr */
                $valueAttr = $valueAttributes[0]->newInstance();
                $dependencies[] = $this->resolveValue($valueAttr->key, $parameter, $className);
                continue;
            }

            $typeName = $type->getName();
            $isCollection = ($typeName === 'array' || $typeName === 'iterable');

            if($isCollection){
                $dependencies[] = $this->resolveCollection($parameter, $className);
                continue;

            }

            $attributes = $parameter->getAttributes(Inject::class);
            if (!empty($attributes)) {
                $injectInstance = $attributes[0]->newInstance();
                $typeName = $injectInstance->concreteClass;
            }

            $dependencies[] = $this->get($typeName);
        }

        return $reflection->newInstanceArgs($dependencies);
    }

    /**
     * Instancie un tableau d'une interface avec les dépendances injecté par récursion
     * @throws Exception
     */
    private function resolveCollection(ReflectionParameter $parameter, string $className): array {
        $attributes = $parameter->getAttributes(InjectArray::class);
        if (empty($attributes)) {
            throw new Exception("Le paramètre tableau '{$parameter->getName()}' dans {$className} nécessite un attribut #[InjectArray].");
        }
        /**
         * @var InjectArray $inject
         */
        $inject = $attributes[0]->newInstance();
        if (!$inject->registry || !$inject->targetInterface) {
            throw new Exception("L'attribut #[InjectArray] pour une collection doit spécifier 'registry' et 'targetInterface'.");
        }

        /**
         * @var Registry $registry
         */
        $registry = $this->get($inject->registry);

        $concreteClasses = $registry->resolve($inject->targetInterface);

        $items = [];
        foreach ($concreteClasses as $concreteClass) {
            $items[] = $this->get($concreteClass);
        }

        return $items;
    }

    /**
     * @throws Exception
     */
    private function resolveValue(string $key, ReflectionParameter $parameter, string $className): mixed
    {
        $value = ConfigParser::getInstance()->findConfigValue($key);

        if ($value === null) {
            if ($parameter->isDefaultValueAvailable()) {
                return $parameter->getDefaultValue();
            }

            throw new Exception(
                "Clé de configuration '{$key}' introuvable pour le paramètre '\${$parameter->getName()}' dans {$className}."
            );
        }

        return $this->castValueToParameterType($value, $parameter);
    }

    private function castValueToParameterType(mixed $value, ReflectionParameter $parameter): mixed
    {
        $type = $parameter->getType();
        if (!$type instanceof \ReflectionNamedType || !is_string($value)) {
            return $value;
        }

        return match ($type->getName()) {
            'int'   => (int) $value,
            'float' => (float) $value,
            'bool'  => filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $value,
            default => $value,
        };
    }
}