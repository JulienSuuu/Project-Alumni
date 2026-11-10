<?php

namespace WebApp\Attributes;

use Attribute;
use WebApp\Loader\Registry\ComponentRegistry;

#[Attribute(Attribute::TARGET_PARAMETER|Attribute::TARGET_PROPERTY)]
class InjectArray
{
    public function __construct(public $targetInterface, public $registry = ComponentRegistry::class )
    {
    }
}