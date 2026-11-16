<?php

namespace WebApp\Attributes\component;

/**
 * Attribut représentant un composant de l'application ( service, controleur, Enriceher, Manager...)
 * <p>En annotant les classes avec les implémentations de cette attribut ils seront mit en cache pour les récupérer lors d'injection</p>
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
interface Component
{
    function getAlias(): ?string;
    function getPriority(): int;
}