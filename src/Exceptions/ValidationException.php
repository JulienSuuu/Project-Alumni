<?php

namespace WebApp\Exceptions;

class ValidationException extends \Exception
{
    public function __construct(readonly array $errors, $message = ""){
        parent::__construct($message);

    }
}