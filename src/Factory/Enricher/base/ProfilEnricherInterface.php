<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\Form\base\FormInterface;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;

/**
 * @template-extends EnricherInterface<UserInterface, ProfilBuilder>
 */
interface ProfilEnricherInterface extends EnricherInterface
{
    public function enrich(UserInterface $user, ProfilBuilder $builder) : void;
}