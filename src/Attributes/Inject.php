<?php

namespace WebApp\Attributes;

use WebApp\Loader\ServiceLoader;

/**
 * Spécifie la classe à injecter dans les paramètres @see ServiceLoader
 */
#[\Attribute(\Attribute::TARGET_PARAMETER)]
class Inject
{
 public function __construct(public string $concreteClass){}
}