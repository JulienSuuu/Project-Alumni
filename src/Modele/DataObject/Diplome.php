<?php

namespace WebApp\Modele\DataObject;

readonly class Diplome implements Entity
{
   function __construct(public string $type, public string $description)
   {

   }
}