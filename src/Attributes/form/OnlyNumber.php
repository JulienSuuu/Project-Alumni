<?php

namespace WebApp\Attributes\form;

use Attribute;

/**
 * Attribut de vérification de formulaire portant sur les nombres
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class OnlyNumber extends FormConstraint
{
    public function __construct(
        public ?int $exactLength = null,
        string $message = "Ce champ doit contenir uniquement des chiffres."
    ) {
        parent::__construct($message);
    }

    /**
     * Vérifie que la valeur saisite est bien un nombre, respectant la taille autorisé si elle est spécifiée
     * @param mixed $value
     * @return bool
     */
    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        $stringVal = (string) $value;

        if (!ctype_digit($stringVal)) {
            return false;
        }

        if ($this->exactLength !== null && mb_strlen($stringVal) !== $this->exactLength) {
            return false;
        }

        return true;
    }
}