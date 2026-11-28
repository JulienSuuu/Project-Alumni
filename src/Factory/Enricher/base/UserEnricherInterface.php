<?php

namespace WebApp\Factory\Enricher\base;

use PhpParser\Builder;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

/**
 * @template-extends EnricherInterface<UserFormInterface, BuilderUtilisateur>
 */
interface UserEnricherInterface extends EnricherInterface
{
    public function enrich(UserFormInterface $user, BuilderUtilisateur $builder): void;
}