<?php

namespace WebApp\Factory;

use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAdmin;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderPrea;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\base\FormInterface;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;

class UserEntityFactory
{
    /**
     * @param UserEnricherInterface[] $enrichers
     */
    public function __construct(
        #[InjectArray(UserEnricherInterface::class)] private array $enrichers
    )
    {
    }

    /**
     * @throws DataNotFoundException
     */
    public function createFromRequest(UserCreateDtoForm $form) : ?Utilisateur {
        $builder = match($form->getRole()){
            Role::Alumni => new BuilderAlumni(),
            Role::Departement => new BuilderDepartement(),
            Role::AdminSystem => new BuilderAdmin(),
            Role::PREA => new BuilderPrea(),
            default => throw new DataNotFoundException("Role invalide")
        };

        foreach ($this->enrichers as $enricher) {
            $enricher->enrich($form, $builder);
        }

        return $builder->build();
    }

}