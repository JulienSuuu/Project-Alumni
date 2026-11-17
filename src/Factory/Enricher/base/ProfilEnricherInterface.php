<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;

/**
 * @template-extends EnricherInterface<UserInterface, ProfilBuilder>
 */
interface ProfilEnricherInterface extends EnricherInterface
{
    /**
     * @param UserInterface $user
     * @param ProfilBuilder $builder
     * @return void
     */
    function enrich(Entity $user, BuilderInterface $builder) : void;
}