<?php

namespace WebApp\Factory\Enricher;


use WebApp\Attributes\component\Enricher;
use WebApp\Factory\Enricher\base\ProfilEnricherInterface;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;

#[Enricher]
class DepartementProfilEnricher implements ProfilEnricherInterface
{

    /**
     * @param UserInterface $user
     * @param ProfilBuilder $builder
     * @return void
     */
    public function enrich(Entity $user, BuilderInterface $builder): void
    {
        if ($user instanceof DepartementAwareInterface) {
            $builder->withDepartement($user->getNamedDepartements());
        }
    }
}