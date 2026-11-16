<?php

namespace WebApp\Loader\Registry;

/**
 * interface représentant un registre
 */
interface Registry
{
    function resolve(string $targetInterface);
}