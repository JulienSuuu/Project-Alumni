<?php

declare(strict_types=1);

namespace WebApp\Validator;

use InvalidArgumentException;
use WebApp\Attributes\component\Validator;
use WebApp\Exceptions\ValidationException;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;
use WebApp\Modele\DataObject\Form\base\FormInterface;

/**
 * Valide un formulaire {@see FormInterface} en déléguant aux {@see FormField} configurés.
 */
#[Validator]
final class FormValidator
{
    /** @var array<string, list<string>> */
    private array $errors = [];

    public function validate(AbstractFormDto $dto): bool
    {
        $this->errors = [];

        $isValid = $dto->validate();
        $this->errors = $dto->getErrors();

        return $isValid;
    }

    /**
     * @throws ValidationException s'il y a des erreurs
     */
    public function validateWithException(AbstractFormDto $dto): void
    {
        if (!$this->validate($dto)) {
            throw new ValidationException($this->getErrors());
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}