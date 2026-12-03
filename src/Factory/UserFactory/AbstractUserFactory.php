<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Factory\UserFactory\base\UserFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

abstract class AbstractUserFactory implements UserFactoryInterface
{
    public final function createFromForm(UserFormInterface $createDtoForm): Utilisateur
    {
        $enrichers = $this->getEnrichers();
        $builder = $this->getBuilder();

        foreach ($enrichers as $enricher) {
            $enricher->enrich($createDtoForm, $builder);
        }

        return $builder->build();
    }

    /**
     * @return UserEnricherInterface[]
     */
    abstract function getEnrichers(): array;
    abstract function getBuilder() : BuilderUtilisateur;
}