<?php

namespace WebApp\Modele\Repository\builder;

/**
 * @template B of SqlQueryInterface
 */
interface SqlQueryInterface
{
    /**
     * @return B
     */
    function self() : SqlQueryInterface;
    function build() : array;
    function buildCount() : array;
}