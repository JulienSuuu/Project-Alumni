<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\Form\base\FormInterface;


/**
 * @template E of object
 * @template B of BuilderInterface
 */
interface EnricherInterface
{
    /**
     * @param E $user
     * @param B $builder
     * @return void
     */
    function enrich(object $user, BuilderInterface $builder) : void;

}