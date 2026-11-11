<?php

namespace WebApp\Factory;

use WebApp\Attributes\InjectArray;
use WebApp\Factory\Enricher\base\ProfilEnricherInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;

class ProfilFactory
{

    /**
     * @param ProfilEnricherInterface[] $enricher
     */
    public function __construct(
        #[InjectArray(ProfilEnricherInterface::class)] private array $enricher
    )
    {
    }


    public function createFromUser(UserInterface $user) : ProfilInterface
    {
        $builder = new ProfilBuilder($user->getId(), $user->getRole());

        foreach ($this->enricher as $enricher) {
            $enricher->enrich($user, $builder);
        }

        return $builder->build();
    }

    private function withDepartment(UserInterface $user, ProfilBuilder $builder): void
    {
        if ($user instanceof DepartementAwareInterface) {
            $builder->withDepartement($user->getNamedDepartements());
        }
    }
}