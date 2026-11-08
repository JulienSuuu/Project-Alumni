<?php

namespace WebApp\Attributes;

use WebApp\Securite\InstanceLoader;

/**
 * Spécifie la classe à injecter dans les paramètres @see InstanceLoader
 */
#[\Attribute(\Attribute::TARGET_PARAMETER)]
class Inject
{
 public function __construct(public string $concreteClass){}
}