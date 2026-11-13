<?php

namespace WebApp\Modele\DataObject\base;

interface DataObjectInterface
{
    public function hasId(String $id) : bool;
}