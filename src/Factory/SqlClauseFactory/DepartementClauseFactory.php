<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements SqlClauseFactoryInterface<AdminDepartement>
 */
#[Factory]
class DepartementClauseFactory implements SqlClauseFactoryInterface
{

    public function supports(?Role $role): bool
    {
        return $role === Role::Departement;
    }

    /**
     * @param AdminDepartement $user
     * @return array
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return ["nomdepartement" => $user->getNamedDepartements()[0]];
    }

    /**
     * @param AdminDepartement $user
     * @return array
     */
    public function getUserListClauseForUser(Utilisateur $user): array
    {


        return [
            'any' => [
                'departements_liste' => $user->getNamedDepartements(),
            ],
        ];
    }
}