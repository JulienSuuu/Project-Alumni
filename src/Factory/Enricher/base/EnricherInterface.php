<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\base\Entity;


/**
 * @template E of Entity
 * @template B of BuilderInterface
 */
interface EnricherInterface
{
    /**
     * @param E $user
     * @param B $builder
     * @return void
     */
    function enrich(Entity $user, BuilderInterface $builder) : void;

}