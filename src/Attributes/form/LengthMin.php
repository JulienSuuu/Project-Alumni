<?php

namespace WebApp\Attributes\form;
/**
 * Attribut de vérification de formulaire sur la taille minimum d'un champ de saisi
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class LengthMin extends FormConstraint
{
    public function __construct(private int $min, string $message = "Texte trop court.")
    {
        parent::__construct($message);
    }

    /**
     * Vérifie si la valeur saisite est supérieur ou égal à celle attribué
     * @param mixed $value
     * @return bool
     */
    public function isValid(mixed $value): bool
    {
        return mb_strlen((string)$value) >= $this->min;
    }
}