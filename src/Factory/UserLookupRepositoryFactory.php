<?php


namespace WebApp\Factory;

use RuntimeException;
use WebApp\Attributes\InjectArray;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedUserLookupInterface;

class UserLookupRepositoryFactory
{
    /**
     * @param PaginatedUserLookupInterface[] $repositories
     */
    public function __construct(
        #[InjectArray(PaginatedUserLookupInterface::class)]
        private array $repositories
    )
    {
    }

    public function forRole(?Role $role, string $key = 'user'): PaginatedUserLookupInterface
    {
        foreach ($this->repositories as $repository) {
            if ($repository->support($role, $key)) {
                return $repository;
            }
        }

        $roleName = $role?->name ?? 'null';

        throw new RuntimeException(
            sprintf('Aucun PaginatedUserLookupInterface trouvé pour le rôle "%s" et la clé "%s".', $roleName, $key)
        );
    }
}