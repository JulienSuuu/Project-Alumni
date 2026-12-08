<?php

declare(strict_types=1);

namespace WebApp\Validator\Hydrator;

use ReflectionClass;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;

/**
 * Hydrate par réflexion des données de formulaire en un objet typé
 * et synchronise les FormField associés.
 */
final class FormHydrator
{
    /**
     * @template T of AbstractFormDto
     * @param class-string<T> $dtoClass
     * @param array<string, mixed> $data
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

            $dto->syncValuesFromProperties();

            return $dto;
        } catch (\Throwable) {
            return $this->createFallbackInstance($dtoClass);
        }
    }

    /**
     * @template T of AbstractFormDto
     * @param class-string<T> $dtoClass
     * @return T
     */
    private function createFallbackInstance(string $dtoClass): object
    {
        $reflection = new ReflectionClass($dtoClass);
        $dto = $reflection->newInstance();

        $dto->syncValuesFromProperties();

        return $dto;
    }
}