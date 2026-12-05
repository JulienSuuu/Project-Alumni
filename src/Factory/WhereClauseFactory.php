<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Factory\SqlClauseFactory\SqlClauseFactoryInterface;
use WebApp\Services\utilisateur\UtilisateurService;

#[Factory]
class WhereClauseFactory
{

    /**
     * @param UtilisateurService $utilisateurService
     * @param SqlClauseFactoryInterface[] $factories
     */
    public function __construct(
        private UtilisateurService $utilisateurService,
        #[InjectArray(SqlClauseFactoryInterface::class)] private array $factories)
    {
    }

    /**
     * @throws DataNotFoundException
     * @throws ForbiddenException
     */
    function getClauseCandidatureForUser(string $id) : array
    {
       $user = $this->utilisateurService->getUtilisateurById($id);
       foreach ($this->factories as $factory) {
           if($factory->supports($user->getRole())){
               return $factory->getCandidatureClauseForUser($user);
           }
       }

       return [];
    }

    /**
     * @throws DataNotFoundException
     * @throws ForbiddenException
     */
    public function getClauseUserListForUser(string $id): array
    {
        $user = $this->utilisateurService->getUtilisateurById($id);
        foreach ($this->factories as $factory) {
            if($factory->supports($user->getRole())){
                return $factory->getUserListClauseForUser($user);
            }
        }
        return [];
    }
}