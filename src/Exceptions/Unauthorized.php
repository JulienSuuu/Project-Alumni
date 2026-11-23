<?php

namespace WebApp\Exceptions;

class Unauthorized extends \Exception
{
    public function __construct()
    {
        parent::__construct("Vous n'êtes pas autorisé à accèder a cette ressource");
    }
}