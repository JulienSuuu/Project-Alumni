<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\AdminDepartementRepository;
use WebApp\Services\UtilisateurService;

#[Factory]
class WhereClauseCandidatureFactory
{
    public function __construct(private UtilisateurService $utilisateurService)
    {
    }

    function getClauseForUser(string $id) : array
    {
        try {
            $user = $this->utilisateurService->getUtilisateurById($id);
            return match ($user->getRole()) {
                Role::Departement => $user instanceof DepartementAwareInterface ? ["nomdepartement" => $user->getNamedDepartements()[0]] : null,
                default => [],
            };
        }catch (\Exception $exception){
            return [];
        }
    }
}