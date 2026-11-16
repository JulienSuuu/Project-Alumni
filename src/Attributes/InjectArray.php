<?php

namespace WebApp\Attributes;

use Attribute;
use WebApp\Loader\Registry\ComponentRegistry;

/**
 * Attribut spécifiant les classes de l'interface du tableau à injecter, et dans quelle registry les récupéré
 */
#[Attribute(Attribute::TARGET_PARAMETER|Attribute::TARGET_PROPERTY)]
class InjectArray
{
    public function __construct(public $targetInterface, public $registry = ComponentRegistry::class )
    {
    }
}