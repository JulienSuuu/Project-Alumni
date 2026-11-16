<?php

namespace WebApp\Validator\Hydrator;

use ReflectionClass;
use WebApp\Attributes\component\Hydrator;

/**
 * Hydrate par réflection des données de formulaire en un objet typé
 */
class FormHydrator
{
    /**
     * @template T of object
     * @param class-string<T> $dtoClass
     * @return T
     */
    public function hydrate(string $dtoClass, array $data): object
    {
        try {
            $reflection = new ReflectionClass($dtoClass);
            $dto = $reflection->newInstance();

            foreach ($reflection->getProperties() as $property) {
                $propertyName = $property->getName();

                if (array_key_exists($propertyName, $data)) {
                    $value = $data[$propertyName];

                    if (is_string($value)) {
                        $value = trim($value);

                        if ($value === '' && $property->getType()?->allowsNull()) {
                            $value = null;
                        }
                    }

                    $property->setValue($dto, $value);
                }
            }

            return $dto;
        }catch (\Exception $e){
            return new $dtoClass();
        }
    }
}