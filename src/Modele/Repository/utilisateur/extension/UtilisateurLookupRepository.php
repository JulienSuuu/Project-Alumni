<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AArchiverRepository;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\Pagination;
use WebApp\Modele\Repository\builder\UserPaginatedResult;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\config\UserQueryConfig;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedUserLookupInterface;

/**
 * Classe utilitaire de la table utilisateur portant sur l'accès aux données des utilisateurs
 * @template-implements PaginatedUserLookupInterface<UtilisateurData>
 */
#[Repository]
class UtilisateurLookupRepository extends PaginatedLookupRepository implements PaginatedUserLookupInterface
{
    public function __construct(
        #[Inject(AArchiverRepository::class)] private AArchiverInjectorInterface $AArchiverInjector,
        private UserQueryConfig $config
    )
    {}

    /**
     * <p>Cherche le rôle associé à un utilisateur pour instancier ensuite la bonne classe {@see Utilisateur}</p>
     * @param string $id l'id de l'utilisateur
     * @return Role|null
     */
    public function findRole(string $id) : ?Role {
        $sql = "SELECT roleutilisateur FROM utilisateur WHERE id = :id";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['id' => $id]);
        $value = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($value === false) return null;
        return Role::tryFrom($value["roleutilisateur"]);
    }

    public function findIdByNonce(string $nonce) : ?string {
        $sql= "SELECT id FROM utilisateur WHERE nonce = :nonce";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['nonce' => $nonce]);
        $value = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        if($value === false) return null;
        return $value["id"];
    }


    /**
     * @param array<string, array<string, mixed>> $where
     * @param array<string, mixed> $filters
     */
    public function getTotal(
        array $where = [],
        array $filters = [],
    ): int {
        $builder = new PaginatedSqlQueryBuilder()
            ->fromConfig(
                config: $this->config,
                filters: $filters,
                whereCriteria: $where,
            );

        return $this->executeCountQuery($builder);
    }

    /**
     * <p>Récupère des utilisateurs selon le nombre d'utilisateur par page choisit à la page courante </p>
     * @param int $page la page courante (ramener à -1)
     * @param int $parPage le nombre d'utilisateur par page
     * @param array $filters
     * @param array $where
     * @param string|null $sortKey
     * @param string|null $direction
     * @return UserPaginatedResult<UtilisateurData> des données
     */
    public function getPage(
        int $page,
        int $parPage = 10,
        array $filters = [],
        array $where = [],
        ?string $sortKey = null,
        ?string $direction = null,
    ): UserPaginatedResult {
        $parPage = $this->getMaxPage($this->config, $parPage);
        $builder = new PaginatedSqlQueryBuilder()
            ->paginate(new Pagination($page, $parPage))
            ->fromConfig(
                config: $this->config,
                filters: $filters,
                sortKey: $sortKey,
                direction: $direction,
                whereCriteria: $where,
            );

        $stmt = $this->executePageQuery($builder, $builder);
        $toArchInject = $this->AArchiverInjector;
        return new UserPaginatedResult(
            array_map(static fn(array $element): UtilisateurData => new UtilisateurData($element,$toArchInject), $stmt->fetchAll(PDO::FETCH_ASSOC)),
            $builder->getPagination()
        );
    }

    public function support(?Role $role, string $key): bool
    {
        return ( $role === Role::AdminSystem || $role === Role::PREA )&& $key === 'user' ;
    }

    public function getConfig(): PaginatedConfigInterface&TableQueryConfigInterface
    {
        return $this->config;
    }
}