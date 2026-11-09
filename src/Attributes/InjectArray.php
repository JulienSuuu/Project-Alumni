<?php

namespace WebApp\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PARAMETER|Attribute::TARGET_PROPERTY)]
class InjectArray
{
    public function __construct(public  $registry, public $targetInterface )
    {
    }
}