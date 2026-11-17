<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

/**
 * @template-extends EnricherInterface<UserFormInterface, BuilderUtilisateur>
 */
interface UserEnricherInterface extends EnricherInterface
{
}