<?php

namespace WebApp\Loader\Registry;

interface Registry
{
    function resolve(string $targetInterface);
}