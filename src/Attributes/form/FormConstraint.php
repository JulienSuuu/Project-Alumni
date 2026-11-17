<?php

namespace WebApp\Attributes\form;

/**
 * Attribut représentant les contraintes de vérification des champs de formulaires
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
abstract class FormConstraint {
    /**
     * @param string $message
     */
    public function __construct(
        public string $message = "Valeur invalide."
    ) {}

    /**
     * vérifie si la valeur saisite est valide selon les critères de l'attribut
     * @param mixed $value
     * @return bool
     */
    abstract public function isValid(mixed $value): bool;

}