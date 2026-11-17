<?php

namespace WebApp\Attributes;

use WebApp\Loader\ServiceLoader;

/**
 * Attribut spécifiant la classe à injecter dans les paramètres, si la propriété visé une interface @see ServiceLoader
 */
#[\Attribute(\Attribute::TARGET_PARAMETER)]
class Inject
{
 public function __construct(public string $concreteClass){}
}