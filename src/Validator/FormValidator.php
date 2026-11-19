<?php

namespace WebApp\Validator;

use ReflectionAttribute;
use ReflectionClass;
use WebApp\Attributes\component\Validator;
use WebApp\Attributes\form\FormConstraint;
use WebApp\Exceptions\ValidationException;
use WebApp\Modele\DataObject\Form\base\FormInterface;

/**
 * Vérifie par réflection les données d'un objet représentant les données saisites dans un formulaire {@see FormInterface}
 */
#[Validator]
class FormValidator
{
    private array $errors = [];

    /**
     * Vérifie si toutes les données sont valides et stocke les erreurs de validation pour les afficher
     * @param object $dto
     * @return bool vrai si vide
     */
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
     *
     * {@link FormValidator::validate()}
     * @throws ValidationException s'il y a des erreurs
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