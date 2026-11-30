<?php

namespace WebApp\Factory;

use RuntimeException;
use Throwable;
use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\AdminDepartementRepository;
use WebApp\Services\utilisateur\UtilisateurService;

#[Factory]
class WhereClauseFactory
{
    public function __construct(private UtilisateurService $utilisateurService)
    {
    }

    function getClauseCandidatureForUser(string $id) : array
    {
        try {
            $user = $this->utilisateurService->getUtilisateurById($id);
            return match ($user->getRole()) {
                Role::Departement => $user instanceof DepartementAwareInterface ? ["nomdepartement" => $user->getNamedDepartements()[0]] : [],
                default => [],
            };
        }catch (\Exception $exception){
            return [];
        }
    }

    /**
     * @throws DataNotFoundException
     */
    public function getClauseUserListForUser(string $id): array
    {
        $user = $this->utilisateurService->getUtilisateurById($id);

        return match ($user->getRole()) {
            Role::Departement => $this->buildDepartementClause($user),
            Role::PREA =>
            ['not_equals'=> [
                'role' => [Role::AdminSystem->value, Role::PREA->value]
            ]],
            default => [],
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDepartementClause(object $user): array
    {
        if (!$user instanceof DepartementAwareInterface) {
            throw new RuntimeException('L\'utilisateur avec le rôle Département doit implémenter DepartementAwareInterface.');
        }

        $departements = $user->getNamedDepartements();

        $validDepartements = array_values(array_unique(array_filter(
            $departements,
            static fn(mixed $dept): bool => is_string($dept) && trim($dept) !== ''
        )));

        if ($validDepartements === []) {
            throw new RuntimeException('Aucun département associé à cet utilisateur Département.');
        }

        return [
            'any' => [
                'departements_liste' => $validDepartements,
            ],
        ];
    }
}