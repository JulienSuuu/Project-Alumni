<?php

namespace WebApp\Modele\DataObject\entity\base;

interface Entity
{
    function getId() : string|int;
}