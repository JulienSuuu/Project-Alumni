<?php

namespace WebApp\Exceptions;

use Throwable;

class CandidatureException extends \Exception
{
    public function __construct(readonly array $erreurs, $message = ""){
        parent::__construct($message);

    }
}