<?php

namespace WebApp\Validator;

use ReflectionAttribute;
use ReflectionClass;
use WebApp\Attributes\component\Validator;
use WebApp\Attributes\form\FormConstraint;
use WebApp\Exceptions\ValidationException;

#[Validator]
class FormValidator
{
    private array $errors = [];

    public function validate(object $dto): bool {
        $reflection = new ReflectionClass($dto);

        foreach ($reflection->getProperties() as $property) {
            $propertyName = $property->getName();
            $value = $property->getValue($dto);


            $attributes = $property->getAttributes(FormConstraint::class, ReflectionAttribute::IS_INSTANCEOF);
            foreach ($attributes as $attribute) {
                /**
                 * @var FormConstraint $constraint
                 */
                $constraint = $attribute->newInstance();

                if(!$constraint->isValid($value)) {
                    $this->errors[$propertyName] ??= $constraint->message;
                    break;
                }
            }

        }

        return empty($this->errors);
    }


    /**
     * @throws ValidationException
     */
    public function validateWithException(object $dto): void {
        if (!$this->validate($dto)) {
            throw new ValidationException($this->getErrors());
        }
    }

    public function getErrors(): array {
        return $this->errors;
    }
}