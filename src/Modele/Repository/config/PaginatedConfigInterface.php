<?php

namespace WebApp\Modele\Repository\config;

interface PaginatedConfigInterface
{
    /**
     * @return int[]
     */
    public function getPerPageConfig() : array;
    public function getMinPerPageConfig() : int;
    public function getMaxPerPageConfig() : int;
}